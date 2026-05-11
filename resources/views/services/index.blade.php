@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Catalog</div>
            <h1 class="page-title">Services</h1>
            <p class="page-subtitle">Keep service names and base rates ready for fast invoice creation.</p>
        </div>
        <a href="{{ route('services.create') }}" class="btn btn-primary">Add Service</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th>Price</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($services as $service)
                    <tr>
                        <td class="fw-bold">{{ $service->name }}</td>
                        <td class="fw-bold">Rs {{ number_format((float)$service->price, 2) }}</td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form method="POST" action="{{ route('services.destroy', $service) }}" class="d-inline">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center py-5 text-secondary">No services found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $services->links() }}</div>
    </div>
@endsection
