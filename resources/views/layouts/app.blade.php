<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Restaurant Orders</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=2">
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">Restaurant<br><span>Order Management</span></div>
            <nav>
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
                <a href="{{ route('orders.index') }}" @class(['active' => request()->routeIs('orders.*') && ! request()->routeIs('orders.create')])>Orders</a>
                <a href="{{ route('orders.create') }}" @class(['active' => request()->routeIs('orders.create')])>New Order</a>
            </nav>
        </aside>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>@yield('title')</h1>
                    <div class="text-muted small">@yield('subtitle')</div>
                </div>
                <a href="{{ route('orders.create') }}" class="btn btn-dark no-print">+ New Order</a>
            </div>

            @if (session('success'))
                <div class="alert alert-light border border-dark">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
