@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">Template preview</div>
            <h1 class="page-title">{{ $template->name }}</h1>
            <p class="page-subtitle">Preview the saved invoice design before using it for PDF generation.</p>
        </div>
        <a href="{{ route('templates.edit', $template) }}" class="btn btn-warning">Edit Template</a>
    </div>

    <div class="card">
        <div class="card-header">Live Preview</div>
        <div class="card-body">
            <iframe class="w-100 rounded" style="height:420px;border:1px solid #e4e7ec;background:#fff;" srcdoc="{{ $template->template_html }}"></iframe>
        </div>
    </div>
@endsection
