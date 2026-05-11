@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Service detail</div>
            <h1 class="page-title">{{ $service->name }}</h1>
            <p class="page-subtitle">Default rate used when this service is added to an invoice.</p>
        </div>
        <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">Edit Service</a>
    </div>

    <div class="section-card p-3 p-lg-4">
        <div class="stat-label">Price</div>
        <div class="stat-value">Rs {{ number_format((float)$service->price, 2) }}</div>
    </div>
@endsection
