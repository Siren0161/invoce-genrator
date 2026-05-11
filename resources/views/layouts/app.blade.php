<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --app-bg: #f6f7fb;
            --app-surface: #ffffff;
            --app-ink: #182033;
            --app-muted: #667085;
            --app-line: #e4e7ec;
            --app-primary: #3157d5;
            --app-primary-dark: #213f9a;
            --app-success: #087f5b;
            --app-warning: #b54708;
            --app-danger: #b42318;
            --app-radius: 8px;
            --app-shadow: 0 14px 40px rgba(24, 32, 51, 0.08);
        }

        body {
            background:
                radial-gradient(circle at 8% -8%, rgba(49, 87, 213, 0.10), transparent 32%),
                linear-gradient(180deg, #fbfcff 0%, var(--app-bg) 280px);
            color: var(--app-ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
        }

        .app-shell { max-width: 1180px; }

        .app-navbar {
            background: rgba(255, 255, 255, 0.88);
            border-bottom: 1px solid rgba(228, 231, 236, 0.9);
            box-shadow: 0 8px 30px rgba(24, 32, 51, 0.06);
            backdrop-filter: blur(14px);
        }

        .brand-mark {
            align-items: center;
            background: linear-gradient(135deg, var(--app-primary), #0f766e);
            border-radius: 8px;
            color: #fff;
            display: inline-flex;
            font-size: 0.82rem;
            font-weight: 800;
            height: 34px;
            justify-content: center;
            width: 34px;
        }

        .navbar-brand {
            color: var(--app-ink);
            font-weight: 800;
            letter-spacing: 0;
        }

        .navbar-brand:hover { color: var(--app-primary); }

        .app-nav {
            background: #eef2ff;
            border: 1px solid #dbe4ff;
            border-radius: 999px;
            gap: 4px;
            padding: 4px;
        }

        .app-nav .nav-link {
            border-radius: 999px;
            color: #344054;
            font-size: 0.92rem;
            font-weight: 700;
            padding: 0.48rem 0.9rem;
        }

        .app-nav .nav-link:hover,
        .app-nav .nav-link.active {
            background: var(--app-surface);
            color: var(--app-primary);
            box-shadow: 0 4px 12px rgba(49, 87, 213, 0.12);
        }

        .page-header {
            align-items: flex-start;
            display: flex;
            gap: 1rem;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .page-kicker {
            color: var(--app-muted);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
        }

        .page-title {
            font-size: clamp(1.45rem, 2vw, 2rem);
            font-weight: 850;
            letter-spacing: 0;
            line-height: 1.15;
            margin: 0;
        }

        .page-subtitle {
            color: var(--app-muted);
            margin: 0.35rem 0 0;
            max-width: 680px;
        }

        .card {
            border: 1px solid var(--app-line);
            border-radius: var(--app-radius);
            box-shadow: var(--app-shadow);
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom-color: var(--app-line);
            font-weight: 800;
        }

        .stat-card {
            background: var(--app-surface);
            border: 1px solid var(--app-line);
            border-radius: var(--app-radius);
            box-shadow: 0 10px 28px rgba(24, 32, 51, 0.06);
            padding: 1rem;
        }

        .stat-label {
            color: var(--app-muted);
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 1.35rem;
            font-weight: 850;
            margin-top: 0.25rem;
        }

        .table {
            --bs-table-striped-bg: #f8faff;
            margin: 0;
        }

        .table thead th {
            background: #f9fafb;
            border-bottom: 1px solid var(--app-line);
            color: #475467;
            font-size: 0.75rem;
            font-weight: 850;
            letter-spacing: 0.06em;
            padding: 0.85rem 1rem;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            border-color: #edf0f5;
            padding: 0.9rem 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover { background: #f8fbff; }

        .btn {
            border-radius: 8px;
            font-weight: 750;
        }

        .btn-primary,
        .btn-success {
            background: var(--app-primary);
            border-color: var(--app-primary);
            box-shadow: 0 10px 20px rgba(49, 87, 213, 0.18);
        }

        .btn-primary:hover,
        .btn-success:hover {
            background: var(--app-primary-dark);
            border-color: var(--app-primary-dark);
        }

        .btn-dark {
            background: #182033;
            border-color: #182033;
        }

        .btn-outline-warning {
            border-color: #fedf89;
            color: var(--app-warning);
        }

        .btn-outline-danger {
            border-color: #fecdca;
            color: var(--app-danger);
        }

        .badge {
            border-radius: 999px;
            font-weight: 800;
            letter-spacing: 0.02em;
            padding: 0.45rem 0.65rem;
        }

        .badge-soft-primary { background: #eef2ff; color: #3157d5; }
        .badge-soft-success { background: #dcfae6; color: var(--app-success); }
        .badge-soft-warning { background: #fffaeb; color: var(--app-warning); }
        .badge-soft-danger { background: #fef3f2; color: var(--app-danger); }
        .badge-soft-neutral { background: #f2f4f7; color: #475467; }

        .form-control,
        .form-select {
            border-color: #d0d5dd;
            border-radius: 8px;
            padding: 0.7rem 0.8rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--app-primary);
            box-shadow: 0 0 0 0.22rem rgba(49, 87, 213, 0.13);
        }

        .form-label {
            color: #344054;
            font-size: 0.86rem;
            font-weight: 750;
        }

        .section-card {
            background: var(--app-surface);
            border: 1px solid var(--app-line);
            border-radius: var(--app-radius);
            box-shadow: var(--app-shadow);
        }

        .amount-input {
            background: #f8fafc;
            font-weight: 850;
            text-align: right;
        }

        .action-group {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            justify-content: flex-end;
        }

        .alert {
            border: 0;
            border-radius: var(--app-radius);
            box-shadow: 0 10px 26px rgba(24, 32, 51, 0.08);
        }

        .pagination {
            flex-wrap: wrap;
            gap: 0.35rem;
            justify-content: flex-end;
            margin-bottom: 0;
        }

        .page-link {
            border-color: var(--app-line);
            border-radius: 8px;
            color: var(--app-primary);
            font-weight: 750;
            min-width: 2.35rem;
            text-align: center;
        }

        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            min-width: 2.9rem;
        }

        .page-item.active .page-link {
            background: var(--app-primary);
            border-color: var(--app-primary);
        }

        .page-item.disabled .page-link {
            background: #f8fafc;
            color: #98a2b3;
        }

        @media (max-width: 767.98px) {
            .page-header {
                align-items: stretch;
                flex-direction: column;
            }

            .app-nav {
                border-radius: 8px;
                margin-top: 0.75rem;
                width: 100%;
            }

            .app-nav .nav-link { text-align: center; }

            .action-group,
            .page-header .btn { width: 100%; }

            nav[role="navigation"] {
                gap: 0.75rem;
            }

            .card-body.border-top nav[role="navigation"],
            .card-body.border-top nav[role="navigation"] > div {
                width: 100%;
            }

            .pagination {
                justify-content: center;
                width: 100%;
            }

            .page-link {
                min-width: 2.15rem;
                padding: 0.45rem 0.65rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light app-navbar sticky-top">
    <div class="container app-shell">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('invoices.index') }}">
            <span class="brand-mark">IA</span>
            <span>Invoice Admin</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <div class="navbar-nav app-nav">
                <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}">Invoices</a>
                <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">Clients</a>
                <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a>
                <a class="nav-link {{ request()->routeIs('templates.*') ? 'active' : '' }}" href="{{ route('templates.index') }}">Templates</a>
            </div>
        </div>
    </div>
</nav>
<main class="container app-shell py-4 py-lg-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
