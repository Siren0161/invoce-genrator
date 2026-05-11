@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Design system</div>
            <h1 class="page-title">Invoice Templates</h1>
            <p class="page-subtitle">Create and maintain reusable invoice layouts for PDF downloads.</p>
        </div>
        <a href="{{ route('templates.create') }}" class="btn btn-primary">Add Template</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse($templates as $template)
                    <tr>
                        <td class="fw-bold">{{ $template->name }}</td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('templates.show', $template) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <a href="{{ route('templates.edit', $template) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form method="POST" action="{{ route('templates.destroy', $template) }}" class="d-inline">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center py-5 text-secondary">No templates found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $templates->links() }}</div>
    </div>
@endsection
