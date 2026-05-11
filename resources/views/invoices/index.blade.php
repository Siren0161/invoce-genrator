@extends('layouts.app')

@section('content')
    @php
        $visibleInvoices = $invoices->getCollection();
        $visibleTotal = $visibleInvoices->sum('final_amount');
        $visibleDue = $visibleInvoices->sum('due_amount');
    @endphp

    <div class="page-header">
        <div>
            <div class="page-kicker">Billing workspace</div>
            <h1 class="page-title">Invoices</h1>
            <p class="page-subtitle">Track client invoices, payment state, due amounts, and PDF exports from one clean view.</p>
        </div>
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">Create Invoice</a>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Visible invoices</div>
                <div class="stat-value">{{ $visibleInvoices->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Visible value</div>
                <div class="stat-value">Rs {{ number_format((float)$visibleTotal, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Due on page</div>
                <div class="stat-value">Rs {{ number_format((float)$visibleDue, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Final Amount</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td><strong>#{{ str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>
                            <div class="fw-bold">{{ $invoice->client->name }}</div>
                            <div class="small text-secondary">{{ $invoice->client->gst_number ?: 'Individual client' }}</div>
                        </td>
                        <td>{{ $invoice->invoice_date->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge {{ $invoice->bill_type === 'gst' ? 'badge-soft-primary' : 'badge-soft-neutral' }}">
                                {{ $invoice->bill_type === 'gst' ? 'GST INVOICE' : 'NON-GST RECEIPT' }}
                            </span>
                        </td>
                        <td class="fw-bold">Rs {{ number_format((float)$invoice->final_amount, 2) }}</td>
                        <td>
                            @php
                                $statusClass = match ($invoice->payment_status) {
                                    'full' => 'badge-soft-success',
                                    'partial' => 'badge-soft-warning',
                                    default => 'badge-soft-danger',
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ strtoupper($invoice->payment_status) }}</span>
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-sm btn-outline-dark">PDF</a>
                                <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this invoice?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-5 text-secondary">No invoices found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $invoices->links() }}</div>
    </div>
@endsection
