@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Accounts</div>
            <h1 class="page-title">Clients</h1>
            <p class="page-subtitle">Manage billing profiles, addresses, and GST details.</p>
        </div>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">Add Client</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th>GST</th><th>Address</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td class="fw-bold">{{ $client->name }}</td>
                        <td><span class="badge badge-soft-neutral">{{ $client->gst_number ?: 'N/A' }}</span></td>
                        <td class="text-secondary">{{ $client->address }}</td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form method="POST" action="{{ route('clients.destroy', $client) }}" class="d-inline">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-5 text-secondary">No clients found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $clients->links() }}</div>
    </div>
@endsection
