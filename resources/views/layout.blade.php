<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dakki - Inventory Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="main-header"><a href="{{ route('home') }}" class="logo">dakki</a></div>

    <div class="main-nav">
        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">DASHBOARD</a>

            <a href="{{ route('products.index') }}"
                class="{{ request()->routeIs('products.*') ? 'active' : '' }}">PRODUCTS CATALOG</a>
            <a href="{{ route('branches.index') }}"
                class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">BRANCHES</a>
            <a href="{{ route('categories.index') }}"
                class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">CATEGORIES</a>

            <a href="{{ route('inventory.index') }}"
                class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">MANAGE INVENTORY</a>
            <a href="{{ route('audit.index') }}" class="{{ request()->routeIs('audit.*') ? 'active' : '' }}">AUDIT LOGS</a>
        </div>
    </div>

    <div class="container">
        @if (session('success'))
            <div class="alert"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif


        @yield('content')
    </div>
</body>

</html>