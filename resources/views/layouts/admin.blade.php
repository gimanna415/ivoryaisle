<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin IvoryAisle</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts: Playfair Display dan Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-black: #1a1a1a;
            --secondary-black: #2d2d2d;
            --light-black: #3a3a3a;
            --dark-gray: #4a4a4a;
            --medium-gray: #6c6c6c;
            --light-gray: #e0e0e0;
            --off-white: #f8f9fa;
            --pure-white: #ffffff;
            --accent-color: #000000;
            --border-color: #dee2e6;
            --pending: #f59e0b;
            --verified: #10b981;
            --rejected: #ef4444;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--off-white);
            color: var(--primary-black);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--primary-black);
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles - Default untuk desktop */
        .sidebar {
            width: 260px;
            background-color: var(--primary-black);
            color: var(--pure-white);
            transition: all 0.3s ease;
            position: fixed;
            height: 100vh;
            z-index: 1050;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
            left: 0;
        }
        
        .sidebar-header {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--dark-gray);
            background-color: var(--secondary-black);
        }
        
        .sidebar-header h4 {
            color: var(--pure-white);
            font-size: 1.5rem;
            margin-bottom: 0;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
        
        .sidebar-nav {
            padding: 1.5rem 0.75rem;
            height: calc(100vh - 140px);
            overflow-y: auto;
        }
        
        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 8px;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
            font-family: 'Montserrat', sans-serif;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav .nav-link:hover {
            color: var(--pure-white);
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--pure-white);
        }
        
        .sidebar-nav .nav-link.active {
            color: var(--pure-white);
            background-color: var(--secondary-black);
            border-left: 3px solid var(--pure-white);
            font-weight: 600;
        }
        
        .sidebar-nav .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.2rem;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 1.5rem;
            border-top: 1px solid var(--dark-gray);
            background-color: var(--primary-black);
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 260px;
            background-color: var(--off-white);
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        .top-navbar {
            background-color: var(--pure-white);
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid var(--border-color);
        }
        
        /* HAMBURGER MENU STYLES */
        .hamburger-menu {
            display: none; /* Sembunyi dulu di desktop */
            background: transparent;
            border: none;
            padding: 0.5rem;
            cursor: pointer;
            width: 30px;
            height: 30px;
            position: relative;
            margin-right: 1rem;
        }
        
        .hamburger-menu .line {
            display: block;
            height: 2px;
            width: 100%;
            background-color: var(--primary-black);
            border-radius: 2px;
            transition: all 0.3s ease;
            position: absolute;
            left: 0;
        }
        
        .hamburger-menu .line:nth-child(1) {
            top: 8px;
        }
        
        .hamburger-menu .line:nth-child(2) {
            top: 14px;
        }
        
        .hamburger-menu .line:nth-child(3) {
            top: 20px;
        }
        
        /* Animasi hamburger saat aktif */
        .hamburger-menu.active .line:nth-child(1) {
            transform: rotate(45deg);
            top: 14px;
        }
        
        .hamburger-menu.active .line:nth-child(2) {
            opacity: 0;
        }
        
        .hamburger-menu.active .line:nth-child(3) {
            transform: rotate(-45deg);
            top: 14px;
        }
        
        .hamburger-menu:hover .line {
            background-color: var(--accent-color);
        }
        
        .top-navbar .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: var(--secondary-black);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pure-white);
            font-weight: 600;
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
        }
        
        .content-wrapper {
            padding: 1.5rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        /* Overlay untuk mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }
        
        /* RESPONSIVE DESIGN - MOBILE */
        @media (max-width: 992px) {
            /* Sidebar di mobile - sembunyi di kiri */
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                transition: transform 0.3s ease;
            }
            
            /* Sidebar saat aktif (terbuka) */
            .sidebar.active {
                transform: translateX(0);
            }
            
            /* Main content penuh lebar di mobile */
            .main-content {
                margin-left: 0 !important;
                width: 100%;
            }
            
            /* Tampilkan hamburger menu di mobile */
            .hamburger-menu {
                display: block;
            }
            
            /* Tampilkan overlay saat sidebar aktif */
            .sidebar-overlay.active {
                display: block;
            }
            
            /* Lock body scroll saat sidebar terbuka */
            body.sidebar-open {
                overflow: hidden;
            }
        }
        
        /* Common Components */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--pure-white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: var(--primary-black) !important;
            color: var(--pure-white) !important;
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-radius: 8px 8px 0 0 !important;
            font-family: 'Playfair Display', serif;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: var(--primary-black);
            color: var(--pure-white);
            border-bottom: 2px solid var(--accent-color);
            font-weight: 600;
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            font-family: 'Playfair Display', serif;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
            color: var(--secondary-black);
            font-family: 'Montserrat', sans-serif;
        }
        
        .btn {
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            border-radius: 4px;
            transition: all 0.2s ease;
            padding: 0.5rem 1rem;
        }
        
        .btn-primary {
            background-color: var(--primary-black);
            border-color: var(--primary-black);
            color: var(--pure-white);
        }
        
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            border-radius: 4px;
            font-family: 'Playfair Display', serif;
        }
        
        .badge-pending {
            background-color: var(--pending) !important;
            color: white;
        }
        
        .badge-verified {
            background-color: var(--verified) !important;
            color: white;
        }
        
        .badge-rejected {
            background-color: var(--rejected) !important;
            color: white;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .admin-footer {
            padding: 1.5rem;
            text-align: center;
            color: var(--medium-gray);
            font-size: 0.9rem;
            border-top: 1px solid var(--light-gray);
            margin-top: 2rem;
            font-family: 'Montserrat', sans-serif;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Overlay untuk mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h4><i class="bi bi-house-door-fill me-2"></i>IvoryAisle</h4>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/venues*') ? 'active' : '' }}" href="{{ route('admin.venues.index') }}">
                            <i class="bi bi-building"></i> Venues
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                            <i class="bi bi-calendar-check"></i> Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('admin/payments*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
                            <i class="bi bi-credit-card"></i> Payments
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-light mb-2" href="{{ route('home') }}">
                        <i class="bi bi-arrow-left me-2"></i> Back to Site
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-grid">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar dengan Hamburger Menu -->
            <div class="top-navbar">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <!-- Hamburger Menu Button -->
                        <button class="hamburger-menu" id="hamburgerMenu">
                            <span class="line"></span>
                            <span class="line"></span>
                            <span class="line"></span>
                        </button>
                        <div>
                            <h5 class="mb-0">@yield('title', 'Admin Panel')</h5>
                            <span class="text-muted small d-none d-md-block">Administration Dashboard</span>
                        </div>
                    </div>
                    
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="d-none d-md-block">
                            <div class="fw-semibold">{{ Auth::user()->name }}</div>
                            <div class="small text-muted">Administrator</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Wrapper -->
            <div class="content-wrapper">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
                
                <!-- Footer -->
                <div class="admin-footer">
                    <div class="row">
                        <div class="col-md-6 text-md-start">
                            &copy; {{ date('Y') }} IvoryAisle Admin Panel. All rights reserved.
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="text-muted">v1.0.0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar untuk mobile
        document.getElementById('hamburgerMenu').addEventListener('click', function(e) {
            e.stopPropagation(); // Mencegah event bubbling
            
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const hamburger = this;
            
            // Toggle class active pada sidebar dan overlay
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            hamburger.classList.toggle('active');
            
            // Toggle class pada body untuk lock scroll
            if (sidebar.classList.contains('active')) {
                document.body.classList.add('sidebar-open');
            } else {
                document.body.classList.remove('sidebar-open');
            }
        });
        
        // Tutup sidebar saat klik overlay
        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const hamburger = document.getElementById('hamburgerMenu');
            const overlay = this;
            
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            hamburger.classList.remove('active');
            document.body.classList.remove('sidebar-open');
        });
        
        // Tutup sidebar saat klik link di dalamnya (untuk mobile)
        document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth < 992) {
                    const sidebar = document.getElementById('sidebar');
                    const overlay = document.getElementById('sidebarOverlay');
                    const hamburger = document.getElementById('hamburgerMenu');
                    
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    hamburger.classList.remove('active');
                    document.body.classList.remove('sidebar-open');
                }
            });
        });
        
        // Auto-hide alerts setelah 5 detik
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            // Jika resize ke ukuran desktop (≥ 992px), pastikan sidebar tidak dalam mode mobile
            if (window.innerWidth >= 992) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                const hamburger = document.getElementById('hamburgerMenu');
                
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                hamburger.classList.remove('active');
                document.body.classList.remove('sidebar-open');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>