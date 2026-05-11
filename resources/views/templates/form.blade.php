@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Template editor</div>
            <h1 class="page-title">{{ $template->exists ? 'Edit Template' : 'Create Template' }}</h1>
            <p class="page-subtitle">Edit the Blade HTML used for invoice PDF styling.</p>
        </div>
    </div>
    <form method="POST" action="{{ $template->exists ? route('templates.update', $template) : route('templates.store') }}">
        @csrf
        @if($template->exists) @method('PUT') @endif
        <div class="section-card p-3 p-lg-4">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input class="form-control" name="name" value="{{ old('name', $template->name) }}" required>
            </div>
            <div>
                <label class="form-label">Template HTML</label>
                <textarea class="form-control font-monospace" rows="16" name="template_html" required>{{ old('template_html', $template->template_html) }}</textarea>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-success px-4">Save Template</button>
        </div>
    </form>
@endsection
