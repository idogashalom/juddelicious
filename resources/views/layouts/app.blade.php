<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">


    <title>Juddelicious_events</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .navbar-brand { font-family: 'Playfair Display', serif; font-weight: 700; color: var(--primary-gold) !important; font-size: 1.8rem; }
        .nav-link { font-weight: 600; color: var(--text-main) !important; margin: 0 10px; }
        .nav-link:hover { color: var(--primary-gold) !important; }
        footer { background: var(--dark-bg); color: var(--secondary-ash); padding: 60px 0; }
        .footer-logo { font-family: 'Playfair Display', serif; color: var(--primary-gold); font-size: 1.5rem; margin-bottom: 20px; display: block; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm" style="border-bottom:5px solid #E3A034">
        <div class="container"  style="border: 2px solid var('--primary-gold');">
            <img src="{{ asset('images/logo.png') }}" alt="Juddelicious Logo" class="navbar-brand-img me-2" style="height: 40px;">
            <a class="navbar-brand" href="{{ route('admin.login') }}">Juddelicious</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('events') }}">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                    
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('cart') }}" class="nav-link position-relative">
                            <i class="fas fa-shopping-cart fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ count(session('cart', [])) }}
                            </span>
                        </a>
                    </li>

                    @auth
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('dashboard') }}" class="nav-link fw-bold">Dashboard</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3" style="border: 2px solid #E3A034; padding: 1px 5px; border-radius: 5px;">
                            <a href="{{ route('login') }}" class="btn btn-gold">Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <span class="footer-logo">Juddelicious</span>
                    <p>Experience the finest golden dining with a touch of premium elegance. Quality food served with love.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h5 class="text-white mb-3">Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('menu') }}" class="text-decoration-none text-secondary">Menu</a></li>
                        <li><a href="{{ route('events') }}" class="text-decoration-none text-secondary">Events</a></li>
                        <li><a href="{{ route('about') }}" class="text-decoration-none text-secondary">About Us</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5 class="text-white mb-3">Contact</h5>
                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2 text-gold"></i>  33 NMA estate, Wumba district Apo AMAC, Abuja 900211</p>
                    <p class="mb-1"><i class="fas fa-phone me-2 text-gold"></i> 0806 123 4567</p>
                    <p><i class="fas fa-envelope me-2 text-gold"></i> juddelicious.events.catering@gmail.com</p>
                </div>
                <div class="col-md-3">
                    <h5 class="text-white mb-3">Newsletter</h5>
                    <div class="input-group">
                        <input type="email" class="form-control bg-dark border-secondary text-white" placeholder="Email">
                        <button class="btn btn-gold">Join</button>
                    </div>
                </div>
            </div>
            <hr class="my-5 border-secondary">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Juddelicious. All rights reserved.Designed with ❤</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
