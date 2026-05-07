<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dakki POS & Inventory</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <nav class="navbar bg-dakki-blue">
        <div class="container-fluid px-4">
            <a class="navbar-brand navbar-brand-top" href="{{ route('dashboard') }}">dakki</a>
        </div>
    </nav>

    <!-- Navigation Links mapped to correct routes -->
    <div class="nav-secondary mb-4">
        <div class="container-fluid px-4">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}"
                        href="{{ route('pos.index') }}">POS System</a>
                </li>
                @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                        href="{{ route('categories.index') }}">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}"
                        href="{{ route('branches.index') }}">Branches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                        href="{{ route('products.index') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('inventory.index') ? 'active' : '' }}"
                        href="{{ route('inventory.index') }}">Inventory</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('stock-in.*') ? 'active' : '' }}"
                        href="{{ route('stock-in.index') }}">Stock In</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('stock-out.*') ? 'active' : '' }}"
                        href="{{ route('stock-out.index') }}">Stock Out</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}"
                        href="{{ route('audit.index') }}">Audit Logs</a>
                </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="container-fluid px-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-auto" style="max-width: 900px;" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mx-auto" style="max-width: 900px;" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Main View Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>