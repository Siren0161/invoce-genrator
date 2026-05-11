<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceTemplate;
use App\Models\Payment;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::with(['client', 'payments'])->latest()->paginate(12);

        return view('invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        return view('invoices.form', [
            'invoice' => new Invoice(['invoice_date' => now()->toDateString(), 'bill_type' => 'gst']),
            'clients' => Client::orderBy('name')->get(),
            'services' => Service::orderBy('name')->get(),
            'templates' => InvoiceTemplate::orderBy('name')->get(),
            'existingItems' => old('items', [['service_id' => '', 'quantity' => 1]]),
            'action' => route('invoices.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateInvoice($request);

        DB::transaction(function () use ($validated) {
            $client = $this->resolveClient($validated);
            [$subTotal, $itemsPayload] = $this->prepareItems($validated['items']);
            $gstAmount = $validated['bill_type'] === 'gst' ? round($subTotal * 0.18, 2) : 0;
            $finalAmount = round($subTotal + $gstAmount, 2);

            $invoice = Invoice::create([
                'client_id' => $client->id,
                'template_id' => $validated['template_id'],
                'invoice_date' => $validated['invoice_date'],
                'bill_type' => $validated['bill_type'],
                'total_amount' => $subTotal,
                'gst_amount' => $gstAmount,
                'final_amount' => $finalAmount,
                'payment_status' => $validated['payment_status'],
            ]);

            $invoice->items()->createMany($itemsPayload);
            $this->recordPayment($invoice, $validated, $finalAmount);
        });

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['client', 'template', 'items.service', 'payments']);

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load(['items', 'payments']);

        return view('invoices.form', [
            'invoice' => $invoice,
            'clients' => Client::orderBy('name')->get(),
            'services' => Service::orderBy('name')->get(),
            'templates' => InvoiceTemplate::orderBy('name')->get(),
            'existingItems' => old(
                'items',
                $invoice->items->map(fn($i) => ['service_id' => $i->service_id, 'quantity' => $i->quantity])->values()->all()
            ),
            'action' => route('invoices.update', $invoice),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $this->validateInvoice($request, true);

        DB::transaction(function () use ($validated, $invoice) {
            $client = $this->resolveClient($validated);
            [$subTotal, $itemsPayload] = $this->prepareItems($validated['items']);
            $gstAmount = $validated['bill_type'] === 'gst' ? round($subTotal * 0.18, 2) : 0;
            $finalAmount = round($subTotal + $gstAmount, 2);

            $invoice->update([
                'client_id' => $client->id,
                'template_id' => $validated['template_id'],
                'invoice_date' => $validated['invoice_date'],
                'bill_type' => $validated['bill_type'],
                'total_amount' => $subTotal,
                'gst_amount' => $gstAmount,
                'final_amount' => $finalAmount,
                'payment_status' => $validated['payment_status'],
            ]);

            $invoice->items()->delete();
            $invoice->items()->createMany($itemsPayload);
            $invoice->payments()->delete();
            $this->recordPayment($invoice, $validated, $finalAmount);
        });

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load(['client', 'template', 'items.service', 'payments']);

        $renderedTemplate = $this->cleanRenderedTemplate(
            Blade::render($invoice->template->template_html, [
                'invoice' => $invoice,
            ]),
            $invoice->template->name
        );

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'companyHeader' => $this->companyHeaderHtml(),
            'renderedTemplate' => $renderedTemplate,
            'termsHtml' => $this->termsHtml(),
        ])->setPaper('a4');

        return $pdf->download('invoice-'.$invoice->id.'.pdf');
    }

    private function validateInvoice(Request $request, bool $isUpdate = false): array
    {
        return $request->validate([
            'template_id' => ['required', Rule::exists('invoice_templates', 'id')],
            'client_id' => ['nullable', Rule::exists('clients', 'id')],
            'new_client_name' => ['nullable', 'required_without:client_id', 'string', 'max:255'],
            'new_client_address' => ['nullable', 'required_without:client_id', 'string'],
            'new_client_gst' => ['nullable', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][A-Z0-9]Z[A-Z0-9]$/'],
            'invoice_date' => ['required', 'date'],
            'bill_type' => ['required', Rule::in(['gst', 'non_gst'])],
            'payment_status' => ['required', Rule::in(['full', 'partial', 'unpaid'])],
            'payment_date' => ['nullable', 'date', 'required_unless:payment_status,unpaid'],
            'payment_method' => ['nullable', 'string', 'max:255'],
            'amount_received' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', Rule::exists('services', 'id')],
            'items.*.quantity' => ['required', 'numeric', 'min:1'],
        ]);
    }

    private function cleanRenderedTemplate(string $html, string $templateName): string
    {
        $html = preg_replace(
            '/\s*<div\b[^>]*>\s*'.preg_quote($templateName, '/').'\s*<\/div>/i',
            '',
            $html
        ) ?? $html;

        $html = preg_replace(
            '/\s*<div\b[^>]*>\s*<table\b[^>]*>(?:(?!<\/div>).)*?Itemized services are shown in the breakdown section below\.(?:(?!<\/div>).)*?<\/table>\s*<\/div>/is',
            '',
            $html
        ) ?? $html;

        return preg_replace(
            '/\s*<div\b[^>]*>\s*<table\b[^>]*>(?:(?!<\/div>).)*?Generated on .*?Thank you for your business\.(?:(?!<\/div>).)*?<\/table>\s*<\/div>/is',
            '',
            $html
        ) ?? $html;
    }

    private function companyHeaderHtml(): string
    {
        $logoPath = public_path('images/company-logo.png');
        $logoDataUri = is_file($logoPath)
            ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($logoPath))
            : '';

        return <<<HTML
<div class="company-header">
    <table>
        <tr>
            <td class="company-logo-cell">
                <img src="{$logoDataUri}" alt="Waplia" class="company-logo">
            </td>
            <td class="company-bank-cell">
                <div class="bank-title">Bank Details</div>
                <div><strong>Bank Name:</strong> IDFC FIRST BANK</div>
                <div><strong>Account Number:</strong> 10196095664</div>
                <div><strong>IFSC Code:</strong> IDFB0042129</div>
                <div><strong>Swift code:</strong> IDFBINBBMUM</div>
                <div><strong>GST:</strong> 08AADCW3171G1ZB</div>
            </td>
        </tr>
    </table>
</div>
HTML;
    }

    private function termsHtml(): string
    {
        return <<<HTML
<div class="terms-box">
    <div class="terms-title">Terms &amp; Conditions</div>
    <ol>
        <li>All payments must be made within the agreed timeline.</li>
        <li>Late payments may incur additional charges.</li>
        <li>All services provided are non-refundable once commenced.</li>
        <li>Any disputes must be reported within 7 days of invoice issuance.</li>
        <li>Waplia Digital Solutions Pvt. Ltd. reserves the right to suspend services for delayed or partial payments.</li>
    </ol>
</div>
HTML;
    }

    private function resolveClient(array $validated): Client
    {
        if (! empty($validated['client_id'])) {
            return Client::findOrFail($validated['client_id']);
        }

        return Client::create([
            'name' => $validated['new_client_name'],
            'address' => $validated['new_client_address'],
            'gst_number' => $validated['new_client_gst'] ?? null,
        ]);
    }

    private function prepareItems(array $items): array
    {
        $subTotal = 0;
        $payload = [];
        $services = Service::whereIn('id', collect($items)->pluck('service_id'))->get()->keyBy('id');

        foreach ($items as $item) {
            /** @var Service $service */
            $service = $services[$item['service_id']];
            $linePrice = (float) $service->price;
            $lineTotal = round($linePrice * (float) $item['quantity'], 2);
            $subTotal += $lineTotal;

            $payload[] = [
                'service_id' => $service->id,
                'quantity' => $item['quantity'],
                'price' => $linePrice,
                'total' => $lineTotal,
            ];
        }

        return [round($subTotal, 2), $payload];
    }

    private function recordPayment(Invoice $invoice, array $validated, float $finalAmount): void
    {
        if ($validated['payment_status'] === 'unpaid') {
            return;
        }

        $amountReceived = $validated['payment_status'] === 'full'
            ? $finalAmount
            : (float) ($validated['amount_received'] ?? 0);

        if ($amountReceived > $finalAmount) {
            abort(422, 'Payment amount cannot exceed total amount.');
        }

        if ($validated['payment_status'] === 'partial' && $amountReceived <= 0) {
            abort(422, 'Partial payment must be greater than zero.');
        }

        Payment::create([
            'invoice_id' => $invoice->id,
            'payment_date' => $validated['payment_date'],
            'amount_received' => $amountReceived,
            'payment_method' => $validated['payment_method'] ?? null,
        ]);
    }
}
