<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MiniShop`s Admin Panel')</title>
    <link rel="icon" type="image/png" href="{{ $settings && $settings->logo ? asset('uploads/images/' . $settings->logo) : asset('uploads/images/default.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
<div class="d-flex flex-grow-1" id="wrapper">

    <!-- Sidebar -->
    <div class="bg-light border-end" id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-3 fs-4 fw-bold">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-blue">
                <img src="{{ $settings && $settings->logo ? asset('uploads/images/' . $settings->logo) : asset('uploads/images/default.png') }}" 
                    alt="Logo" class="rounded-circle" width="90" height="70">
                {{ $settings->store_name ?? 'MiniShop' }}
            </a>
        </div>
        <div class="list-group list-group-flush">

            <a href="{{ route('admin.dashboard') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('admin.dashboard')) active @endif">
                <i class="fa-solid fa-gauge me-2"></i> Панель инструментов
            </a>

            <a href="{{ route('admin.users') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('admin.users*')) active @endif">
                <i class="fa-solid fa-users me-2"></i> Пользователи
            </a>

            <a href="{{ route('admin.products') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('admin.products*')) active @endif">
                <i class="fa-solid fa-box me-2"></i> Продукты
            </a>

            <a href="{{ route('admin.categories') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('categories*')) active @endif">
                <i class="fa-solid fa-tags me-2"></i> Категории
            </a>

            <a href="{{ route('admin.orders') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('admin.orders*')) active @endif">
                <i class="fa-solid fa-cart-shopping me-2"></i> Заказы
            </a>

            <a href="{{ route('admin.reports') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('admin.reports*')) active @endif">
                <i class="fa-solid fa-chart-line me-2"></i> Отчеты
            </a>

            <a href="{{ route('admin.settings') }}"
               class="list-group-item list-group-item-action @if(request()->routeIs('admin.settings*')) active @endif">
                <i class="fa-solid fa-gear me-2"></i> Настройки
            </a>

        </div>
    </div>

    <!-- Page Content -->
    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom px-3">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <button class="btn btn-outline-primary" id="sidebarToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <span class="navbar-text fw-bold">
                    Админ панель {{ $settings->store_name ?? 'MiniShop' }} 
                </span>

                <!-- PROFILE DROPDOWN -->
                <div class="dropdown">
                    <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ Auth::user()->image ? asset('uploads/images/' . Auth::user()->image) : asset('uploads/images/default.png') }}"
                             alt="Profile" class="rounded-circle me-2" width="40" height="40">
                        <span class="fw-semibold">{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="profileDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                <i class="fa-solid fa-user me-2"></i>Профиль
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Выход
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid mt-4">
            @yield('content')
        </div>
    </div>
</div>
@include('admin.partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toggleButton = document.getElementById('sidebarToggle');
    const wrapper = document.getElementById('wrapper');
    toggleButton.addEventListener('click', () => {
        wrapper.classList.toggle('toggled');
    });
</script>
</body>
</html>
