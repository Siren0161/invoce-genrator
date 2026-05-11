@extends('layouts.app')

@section('content')
    @php
        $statusClass = match ($invoice->payment_status) {
            'full' => 'badge-soft-success',
            'partial' => 'badge-soft-warning',
            default => 'badge-soft-danger',
        };
    @endphp

    <div class="page-header">
        <div>
            <div class="page-kicker">Invoice detail</div>
            <h1 class="page-title">Invoice #{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</h1>
            <p class="page-subtitle">
                {{ $invoice->client->name }} · {{ $invoice->invoice_date->format('d M Y') }}
                <span class="badge {{ $statusClass }} ms-1">{{ strtoupper($invoice->payment_status) }}</span>
            </p>
        </div>
        <div class="action-group">
            <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-dark">Download PDF</a>
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="section-card h-100 p-3 p-lg-4">
                <div class="page-kicker">Bill to</div>
                <h2 class="h5 fw-bold mb-2">{{ $invoice->client->name }}</h2>
                <p class="text-secondary mb-2">{{ $invoice->client->address }}</p>
                <span class="badge badge-soft-neutral">GST: {{ $invoice->client->gst_number ?: 'N/A (Individual)' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="section-card h-100 p-3 p-lg-4">
                <div class="d-flex justify-content-between gap-3 mb-3">
                    <div>
                        <div class="page-kicker">Document</div>
                        <div class="fw-bold">{{ $invoice->bill_type === 'gst' ? 'GST Tax Invoice' : 'Non-GST Receipt' }}</div>
                    </div>
                    <span class="badge {{ $invoice->bill_type === 'gst' ? 'badge-soft-primary' : 'badge-soft-neutral' }} align-self-start">
                        {{ $invoice->bill_type === 'gst' ? 'GST' : 'NON-GST' }}
                    </span>
                </div>
                <div class="row g-2">
                    <div class="col-6"><div class="text-secondary small">Subtotal</div><div class="fw-bold">Rs {{ number_format((float)$invoice->total_amount, 2) }}</div></div>
                    <div class="col-6"><div class="text-secondary small">{{ $invoice->bill_type === 'gst' ? 'GST (18%)' : 'GST' }}</div><div class="fw-bold">Rs {{ number_format((float)$invoice->gst_amount, 2) }}</div></div>
                    <div class="col-6"><div class="text-secondary small">Paid</div><div class="fw-bold text-success">Rs {{ number_format((float)$invoice->paid_amount, 2) }}</div></div>
                    <div class="col-6"><div class="text-secondary small">Due</div><div class="fw-bold text-danger">Rs {{ number_format((float)$invoice->due_amount, 2) }}</div></div>
                </div>
                <div class="border-top mt-3 pt-3 d-flex justify-content-between align-items-center">
                    <span class="text-secondary fw-semibold">Final amount</span>
                    <span class="h4 mb-0 fw-bold">Rs {{ number_format((float)$invoice->final_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Services</span>
            <span class="badge badge-soft-neutral">{{ $invoice->items->count() }} item{{ $invoice->items->count() === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th class="text-center" style="width: 90px;">Qty</th>
                        <th class="text-end" style="width: 110px;">Rate</th>
                        <th class="text-end" style="width: 120px;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->service->name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rs {{ number_format((float)$item->price, 2) }}</td>
                        <td class="text-end fw-bold">Rs {{ number_format((float)$item->total, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
