@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Client profile</div>
            <h1 class="page-title">{{ $client->name }}</h1>
            <p class="page-subtitle">{{ $client->address }}</p>
        </div>
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">Edit Client</a>
    </div>

    <div class="section-card p-3 p-lg-4">
        <div class="stat-label">GST Number</div>
        <div class="stat-value">{{ $client->gst_number ?: 'N/A' }}</div>
    </div>
@endsection
