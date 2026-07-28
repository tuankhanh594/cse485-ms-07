<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - MiniShop</title>
    <style>
        :root { --bg: #f3f4f6; --sidebar: #111827; --text: #111827; --accent: #2563eb; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Segoe UI", Tahoma, sans-serif; background: var(--bg); color: var(--text); }
        .app { display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: var(--sidebar); color: #fff; padding: 1.25rem; }
        .sidebar a { display: block; color: #d1d5db; text-decoration: none; padding: .75rem 1rem; margin-bottom: 0.5rem; border-radius: 6px; }
        .sidebar a:hover, .sidebar a.active { background: #374151; color: #fff; font-weight: bold; }
        .main { flex: 1; display: flex; flex-direction: column; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 1rem 1.5rem; font-weight: 600; font-size: 1.25rem; }
        .content { padding: 1.5rem; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: .75rem; text-align: left; }
        .btn { display: inline-block; background: var(--accent); color: #fff; padding: .5rem .9rem; border-radius: 6px; text-decoration: none; border: 0; cursor: pointer; }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <h2>MiniShop Admin</h2>
        <!-- Menu với Logic Active -->
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Danh mục</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Sản phẩm</a>
        <a href="{{ route('admin.about') }}" class="{{ request()->routeIs('admin.about') ? 'active' : '' }}">Giới thiệu</a>
    </aside>
    
    <div class="main">
        <header class="topbar">@yield('page_heading', 'Dashboard')</header>
        <main class="content">
            <!-- Nhúng Flash messages -->
            @include('partials.flash')
            
            <!-- Vùng nhồi nội dung -->
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>