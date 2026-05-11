<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::latest()->paginate(12);

        return view('services.index', compact('services'));
    }

    public function create(): View
    {
        return view('services.form', ['service' => new Service()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Service::create($this->validateService($request));

        return redirect()->route('services.index')->with('success', 'Service created successfully.');
    }

    public function show(Service $service): View
    {
        return view('services.show', compact('service'));
    }

    public function edit(Service $service): View
    {
        return view('services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $service->update($this->validateService($request));

        return redirect()->route('services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->invoiceItems()->exists()) {
            return redirect()
                ->route('services.index')
                ->withErrors([
                    'service' => 'This service is already used by one or more invoices and cannot be deleted.',
                ]);
        }

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }

    private function validateService(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01'],
        ]);
    }
}
