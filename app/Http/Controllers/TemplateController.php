<?php

namespace App\Http\Controllers;

use App\Models\InvoiceTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        $templates = InvoiceTemplate::latest()->paginate(12);

        return view('templates.index', compact('templates'));
    }

    public function create(): View
    {
        return view('templates.form', ['template' => new InvoiceTemplate()]);
    }

    public function store(Request $request): RedirectResponse
    {
        InvoiceTemplate::create($this->validateTemplate($request));

        return redirect()->route('templates.index')->with('success', 'Template created successfully.');
    }

    public function show(InvoiceTemplate $template): View
    {
        return view('templates.show', compact('template'));
    }

    public function edit(InvoiceTemplate $template): View
    {
        return view('templates.form', compact('template'));
    }

    public function update(Request $request, InvoiceTemplate $template): RedirectResponse
    {
        $template->update($this->validateTemplate($request));

        return redirect()->route('templates.index')->with('success', 'Template updated successfully.');
    }

    public function destroy(InvoiceTemplate $template): RedirectResponse
    {
        if ($template->invoices()->exists()) {
            return redirect()
                ->route('templates.index')
                ->withErrors([
                    'template' => 'This template is already used by one or more invoices and cannot be deleted.',
                ]);
        }

        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template deleted successfully.');
    }

    public function preview(InvoiceTemplate $template): JsonResponse
    {
        return response()->json([
            'html' => $template->template_html,
            'name' => $template->name,
        ]);
    }

    private function validateTemplate(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'template_html' => ['required', 'string'],
        ]);
    }
}
