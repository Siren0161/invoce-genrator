@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Service catalog</div>
            <h1 class="page-title">{{ $service->exists ? 'Edit Service' : 'Create Service' }}</h1>
            <p class="page-subtitle">Define a reusable service and its default billing rate.</p>
        </div>
    </div>
    <form method="POST" action="{{ $service->exists ? route('services.update', $service) : route('services.store') }}">
        @csrf
        @if($service->exists) @method('PUT') @endif
        <div class="section-card p-3 p-lg-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name', $service->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Price</label>
                    <input class="form-control amount-input" name="price" type="number" step="0.01" min="0.01" value="{{ old('price', $service->price) }}" required>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-success px-4">Save Service</button>
        </div>
    </form>
@endsection
