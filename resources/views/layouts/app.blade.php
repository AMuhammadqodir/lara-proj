<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MiniShop')</title>
    <link rel="icon" type="image/png" href="{{ $settings && $settings->logo ? asset('uploads/images/' . $settings->logo) : asset('uploads/images/default.png') }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('user.dashboard') }}">
                <img src="{{ $settings && $settings->logo ? asset('uploads/images/' . $settings->logo) : asset('uploads/images/default.png') }}" 
                    alt="Logo" class="rounded-circle" width="90" height="70">
                {{ $settings->store_name ?? 'MiniShop' }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('user.dashboard') }}" class="nav-link">Bosh sahifa</a></li>
                    <li class="nav-item"><a href="{{ route('user.cart') }}" class="nav-link">Savatcha</a></li>
                    <li class="nav-item"><a href="{{ route('user.wishlist') }}" class="nav-link">Sevimlilar</a></li>
                    <li class="nav-item"><a href="{{ route('user.orders') }}" class="nav-link">Buyurtmalar</a></li>

                    @auth
                        <!-- Agar foydalanuvchi tizimga kirgan bo‘lsa -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarUserDropdown"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ Auth::user()->image ? asset('uploads/images/' . Auth::user()->image) : asset('uploads/images/default.png') }}"
                                    alt="User" width="35" height="35" class="rounded-circle me-2">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="navbarUserDropdown">
                                <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="fa-solid fa-user me-2"></i>Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i>Chiqish
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <!-- Agar foydalanuvchi tizimga kirmagan bo‘lsa -->
                        <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Kirish</a></li>
                        <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Ro‘yxatdan o‘tish</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('admin.partials.footer')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
