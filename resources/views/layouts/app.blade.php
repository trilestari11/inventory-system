<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Inventory')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-bottom: 3px solid #764ba2;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.3rem;
        }
        .navbar-brand i {
            margin-right: 8px;
        }
        .sidebar {
            background: linear-gradient(180deg, #2d3436 0%, #1e272e 100%);
            min-height: 100vh;
            padding: 20px 0;
            position: sticky;
            top: 0;
            box-shadow: 2px 0 8px rgba(0,0,0,0.2);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.75);
            border-left: 4px solid transparent;
            padding: 12px 1.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(102, 126, 234, 0.1);
            border-left-color: #667eea;
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(102, 126, 234, 0.2);
            border-left-color: #667eea;
        }
        .sidebar hr {
            margin: 15px 0 !important;
            opacity: 0.1;
        }
        .sidebar p {
            color: rgba(255,255,255,0.5) !important;
            font-size: 0.85rem;
            padding: 0 1.5rem;
            margin: 15px 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .main-content {
            padding: 30px 20px;
        }
        .card {
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }
        .card-header {
            border-radius: 10px 10px 0 0;
            font-weight: 600;
            border-bottom: 2px solid rgba(0,0,0,0.05);
        }
        .stat-card {
            border-left: 5px solid #667eea;
            background: linear-gradient(135deg, #f5f7fa 0%, #fff 100%);
        }
        .stat-card h3 {
            color: #2d3436;
            font-weight: 700;
        }
        .stat-card .text-muted {
            color: #636e72 !important;
            font-weight: 600;
        }
        .stat-card.masuk {
            border-left-color: #00b894;
            background: linear-gradient(135deg, rgba(0, 184, 148, 0.05) 0%, #fff 100%);
        }
        .stat-card.keluar {
            border-left-color: #d63031;
            background: linear-gradient(135deg, rgba(214, 48, 49, 0.05) 0%, #fff 100%);
        }
        .stat-card.produk {
            border-left-color: #0984e3;
            background: linear-gradient(135deg, rgba(9, 132, 227, 0.05) 0%, #fff 100%);
        }
        .btn {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .btn:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateY(-1px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6d3f91 100%);
            border: none;
            color: white;
        }
        .btn-info {
            background: linear-gradient(135deg, #0984e3 0%, #00b4db 100%);
            border: none;
            color: white;
        }
        .btn-danger {
            background: linear-gradient(135deg, #d63031 0%, #e17055 100%);
            border: none;
        }
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 700;
            color: #2d3436;
        }
        .table tbody tr {
            transition: all 0.3s ease;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-boxes"></i> Inventory System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <nav class="nav flex-column">
                    <a class="nav-link {{ Route::currentRouteName() == 'dashboard' ? 'active' : '' }}" 
                       href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    
                    <a class="nav-link {{ Str::startsWith(Route::currentRouteName(), 'produk') ? 'active' : '' }}" 
                       href="{{ route('produk.index') }}">
                        <i class="fas fa-box"></i> Produk
                    </a>

                    @if(auth()->user()->isAdmin())
                        <hr style="border-color: rgba(255,255,255,0.2); margin: 15px 0;">
                        <p style="color: rgba(255,255,255,0.6); font-size: 0.85rem; padding: 0 1.5rem; margin: 10px 0;">
                            Admin Menu
                        </p>
                        
                        <a class="nav-link {{ Str::startsWith(Route::currentRouteName(), 'stok-masuk') ? 'active' : '' }}" 
                           href="{{ route('stok-masuk.index') }}">
                            <i class="fas fa-arrow-down"></i> Stok Masuk
                        </a>
                        
                        <a class="nav-link {{ Str::startsWith(Route::currentRouteName(), 'stok-keluar') ? 'active' : '' }}" 
                           href="{{ route('stok-keluar.index') }}">
                            <i class="fas fa-arrow-up"></i> Stok Keluar
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5>Terjadi Kesalahan:</h5>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
