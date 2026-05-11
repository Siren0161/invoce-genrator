@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Client profile</div>
            <h1 class="page-title">{{ $client->exists ? 'Edit Client' : 'Create Client' }}</h1>
            <p class="page-subtitle">Save billing details once and reuse them across invoices.</p>
        </div>
    </div>
    <form method="POST" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
        @csrf
        @if($client->exists) @method('PUT') @endif
        <div class="section-card p-3 p-lg-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name', $client->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">GST Number (Optional)</label>
                    <input class="form-control" name="gst_number" value="{{ old('gst_number', $client->gst_number) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="4" required>{{ old('address', $client->address) }}</textarea>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-success px-4">Save Client</button>
        </div>
    </form>
@endsection
