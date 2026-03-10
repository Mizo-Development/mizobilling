<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Admin' }} — {{ config('app.name') }} Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Fade-in animations */
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideDown { from { opacity: 0; max-height: 0; } to { opacity: 1; max-height: 200px; } }

        .content-wrapper .container-fluid > * { animation: fadeIn 0.35s ease-out both; }
        .content-wrapper .container-fluid > *:nth-child(1) { animation-delay: 0.02s; }
        .content-wrapper .container-fluid > *:nth-child(2) { animation-delay: 0.06s; }
        .content-wrapper .container-fluid > *:nth-child(3) { animation-delay: 0.10s; }
        .content-wrapper .container-fluid > *:nth-child(4) { animation-delay: 0.14s; }
        .content-wrapper .container-fluid > *:nth-child(5) { animation-delay: 0.18s; }

        /* Card hover effects */
        .card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.12) !important; }
        .small-box { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .small-box:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important; }

        /* Sidebar nav smooth transitions */
        .nav-sidebar .nav-link { transition: all 0.2s ease; }
        .nav-sidebar .nav-link:hover { padding-left: 1.2rem; }

        /* Button press effect */
        .btn { transition: all 0.15s ease; }
        .btn:active { transform: scale(0.97); }

        /* Flash messages */
        .alert { animation: slideDown 0.3s ease-out both; }

        /* Table row hover */
        .table-hover tbody tr { transition: background-color 0.15s ease; }

        /* Content header fade */
        .content-header { animation: fadeIn 0.3s ease-out both; }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link text-sm" href="{{ route('dashboard') }}"><i class="fas fa-external-link-alt mr-1"></i> Client Area</a></li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link btn btn-link text-sm"><i class="fas fa-sign-out-alt mr-1"></i> Logout</button></form>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-bold ml-2">Mizo<span class="text-info">Billing</span></span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info"><a href="#" class="d-block">{{ auth()->user()->name }}</a></div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
                    <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p></a></li>
                    <li class="nav-header">MANAGEMENT</li>
                    <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="nav-icon fas fa-shopping-cart"></i><p>Orders</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}"><i class="nav-icon fas fa-server"></i><p>Services</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.invoices.index') }}" class="nav-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}"><i class="nav-icon fas fa-file-invoice-dollar"></i><p>Invoices</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="nav-icon fas fa-money-bill"></i><p>Payments</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}"><i class="nav-icon fas fa-headset"></i><p>Tickets @if(($openTickets = \App\Models\Ticket::open()->count()) > 0)<span class="badge badge-warning right">{{ $openTickets }}</span>@endif</p></a></li>
                    <li class="nav-header">CATALOG</li>
                    <li class="nav-item"><a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="nav-icon fas fa-folder"></i><p>Categories</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="nav-icon fas fa-box"></i><p>Products</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.coupons.index') }}" class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"><i class="nav-icon fas fa-tags"></i><p>Coupons</p></a></li>
                    <li class="nav-header">USERS</li>
                    <li class="nav-item"><a href="{{ route('admin.customers.index') }}" class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="nav-icon fas fa-users"></i><p>Customers</p></a></li>
                    <li class="nav-header">CONTENT</li>
                    <li class="nav-item"><a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}"><i class="nav-icon fas fa-bullhorn"></i><p>Announcements</p></a></li>
                    <li class="nav-header">INTEGRATIONS</li>
                    <li class="nav-item"><a href="{{ route('admin.extensions.index') }}" class="nav-link {{ request()->routeIs('admin.extensions.*') ? 'active' : '' }}"><i class="nav-icon fas fa-puzzle-piece"></i><p>Extensions</p></a></li>
                    <li class="nav-header">SYSTEM</li>
                    <li class="nav-item"><a href="{{ route('admin.audit-log.index') }}" class="nav-link {{ request()->routeIs('admin.audit-log.*') ? 'active' : '' }}"><i class="nav-icon fas fa-clipboard-list"></i><p>Audit Log</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.email-templates.index') }}" class="nav-link {{ request()->routeIs('admin.email-templates.*') ? 'active' : '' }}"><i class="nav-icon fas fa-envelope"></i><p>Email Templates</p></a></li>
                    <li class="nav-item"><a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="nav-icon fas fa-cog"></i><p>Settings</p></a></li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>{{ $pageTitle ?? '' }}</h1>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show"><button type="button" class="close" data-dismiss="alert">&times;</button>{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show"><button type="button" class="close" data-dismiss="alert">&times;</button>{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif
                {{ $slot }}
            </div>
        </section>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
