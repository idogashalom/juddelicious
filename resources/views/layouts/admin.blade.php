<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juddelicious Admin - @yield('title')</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sidebar-width: 280px;
            --sidebar-bg: #1a1a1a;
            --main-bg: #f4f7f6;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        body {
            background-color: var(--main-bg);
            font-family: 'Inter', sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: #fff;
            position: fixed;
            height: 100vh;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1001;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        .sidebar.collapsed {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        .sidebar-brand {
            padding: 2.5rem 2rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-nav {
            padding: 1.5rem 1rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #b0b0b0;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar-link i {
            width: 25px;
            font-size: 1.1rem;
            margin-right: 15px;
            transition: all 0.3s ease;
        }

        .sidebar-link:hover {
            background: rgba(227, 160, 52, 0.1);
            color: var(--primary-gold);
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: var(--primary-gold);
            color: #fff;
            box-shadow: 0 4px 15px rgba(227, 160, 52, 0.3);
        }

        .sidebar-link.active i {
            color: #fff;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 0;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Top Navbar */
        .top-navbar {
            background: #fff;
            padding: 1rem 2rem;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            box-shadow: var(--card-shadow);
        }

        .toggle-btn {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-btn:hover {
            background: #e9ecef;
            color: var(--primary-gold);
        }

        /* Stats Cards */
        .stat-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 24px;
            border: none;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
        }

        .icon-box {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.25rem;
            margin-bottom: 1.25rem;
        }

        /* Dark Mode Adjustments */
        [data-theme="dark"] {
            --main-bg: #121212;
            --sidebar-bg: #000;
        }
        
        [data-theme="dark"] .top-navbar,
        [data-theme="dark"] .stat-card,
        [data-theme="dark"] .card-premium {
            background: #1e1e1e;
            color: #fff;
        }

        [data-theme="dark"] .toggle-btn {
            background: #2d2d2d;
            color: #fff;
        }

        [data-theme="dark"] .text-secondary {
            color: #b0b0b0 !important;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <span class="text-gold fw-bold">Juddelicious</span>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="sidebar-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.analytics') }}" class="sidebar-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>Analytics</span>
                </a>
                
                <div style="margin: 2rem 1rem 1rem; border-top: 1px solid rgba(255,255,255,0.05);"></div>

                <a href="#" class="sidebar-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt text-danger"></i>
                    <span class="text-danger">Logout</span>
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content" id="main-content">
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <div class="toggle-btn me-4" id="toggle-sidebar">
                        <i class="fas fa-bars"></i>
                    </div>
                    <h4 class="mb-0 fw-bold">@yield('title')</h4>
                </div>
                <div class="d-flex align-items-center">
                    <div class="toggle-btn me-4" id="dark-mode-btn">
                        <i class="fas fa-moon"></i>
                    </div>
                    <div class="dropdown">
                        <div class="d-flex align-items-center bg-light p-2 rounded-3" data-bs-toggle="dropdown" style="cursor: pointer;">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=E3A034&color=fff" class="rounded-3 me-2" width="35" height="35">
                            <div class="me-2 d-none d-sm-block">
                                <p class="mb-0 small fw-bold leading-none">Admin User</p>
                                <p class="mb-0 smaller text-secondary" style="font-size: 0.7rem;">Super Admin</p>
                            </div>
                            <i class="fas fa-chevron-down small text-secondary"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user-circle me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item py-2 text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleBtn = document.getElementById('toggle-sidebar');
        const darkModeBtn = document.getElementById('dark-mode-btn');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        darkModeBtn.addEventListener('click', () => {
            const html = document.documentElement;
            if (html.getAttribute('data-theme') === 'light') {
                html.setAttribute('data-theme', 'dark');
                darkModeBtn.classList.replace('fa-moon', 'fa-sun');
            } else {
                html.setAttribute('data-theme', 'light');
                darkModeBtn.classList.replace('fa-sun', 'fa-moon');
            }
        });
    </script>
</body>
</html>
