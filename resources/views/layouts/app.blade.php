<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - IvoryAisle</title>

    <!-- Bootstrap Offline - PERIKSA PATH INI -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary-black: #000000;
            --primary-white: #FFFFFF;
            --soft-gray: #F8F8F8;
            --text-gray: #666666;
            --border-gray: #E5E5E5;
            --dark-bg: #1a1a1a;
            --playfair: 'Playfair Display', serif;
            --montserrat: 'Montserrat', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--montserrat);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* ==================== NAVBAR ==================== */
        /* ==================== NAVBAR FIX ==================== */
        .navbar-elegant {
            background-color: var(--primary-white);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.04);
            padding: 0;
        }

        .navbar-elegant.scrolled {
            box-shadow: 0 2px 30px rgba(0, 0, 0, 0.08);
        }

        /* Override Bootstrap container */
        .navbar-elegant .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 1.5rem 2rem !important;
            /* Force padding */
            width: 100%;
        }

        /* Pastikan container menggunakan full width */
      .navbar-elegant .container,
.navbar-elegant .container-fluid {
    max-width: 1400px;
    width: 100%;
}


        /* Hapus semua padding/margin dari bootstrap default */
        .navbar-elegant>.container-fluid,
        .navbar-elegant>.container {
            max-width: 1400px;
            padding-left: 2rem !important;
            padding-right: 2rem !important;
        }

        /* ==================== LOGO ==================== */
        .navbar-brand-elegant {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 0.75rem;
            transition: transform 0.3s ease;
        }

        .navbar-brand-elegant:hover {
            transform: translateY(-2px);
        }

        .logo-image {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-name {
            font-family: var(--playfair);
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--primary-black);
            line-height: 1;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .brand-tagline {
            font-family: var(--montserrat);
            font-size: 0.65rem;
            font-weight: 400;
            color: var(--text-gray);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 0;
            margin-top: 2px;
        }

        /* ==================== NAV LINKS ==================== */
        .nav-link-elegant {
            font-family: var(--montserrat);
            font-size: 0.95rem;
            font-weight: 400;
            color: var(--primary-black) !important;
            text-decoration: none;
            letter-spacing: 0.5px;
            padding: 0.5rem 0;
            margin: 0 1.5rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link-elegant::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 30px;
            height: 2px;
            background-color: var(--primary-black);
            transition: transform 0.3s ease;
        }

        .nav-link-elegant:hover::before,
        .nav-link-elegant.active::before {
            transform: translateX(-50%) scaleX(1);
        }

        .nav-link-elegant.active {
            font-weight: 500;
        }

        /* ==================== NAV ACTIONS ==================== */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-icon {
            color: var(--primary-black);
            font-size: 1.1rem;
            transition: all 0.3s ease;
            position: relative;
            text-decoration: none;
            padding: 0.5rem;
        }

        .nav-icon:hover {
            transform: translateY(-2px);
            color: var(--primary-black);
        }

        .booking-badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: var(--primary-black);
            color: var(--primary-white);
            font-size: 0.65rem;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* ==================== USER DROPDOWN ==================== */
        .dropdown {
            position: relative;
            z-index: 1060;
        }

        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: none;
            border: 1px solid var(--border-gray);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--montserrat);
            font-size: 0.9rem;
            color: var(--primary-black);
        }

        .user-dropdown-toggle:hover {
            border-color: var(--primary-black);
            background-color: var(--soft-gray);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--primary-black);
            color: var(--primary-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .dropdown-menu-ivory {
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            padding: 0.5rem 0;
            min-width: 200px;
            margin-top: 10px !important;
            z-index: 1070 !important;
            position: absolute !important;
        }

        .dropdown-item-ivory {
            padding: 1rem 1.25rem;
            font-family: var(--montserrat);
            font-size: 0.9rem;
            color: var(--primary-black);
            transition: all 0.2s ease;
            background: none;
            border: none;
            text-align: left;
            width: 100%;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .dropdown-item-ivory:hover {
            background-color: var(--soft-gray);
        }

        /* ==================== AUTH BUTTONS ==================== */
        .btn-auth {
            font-family: var(--montserrat);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.65rem 1.75rem;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            border: 1px solid transparent;
        }

        .btn-login {
            color: var(--primary-black);
            border-color: var(--primary-black);
            background: transparent;
        }

        .btn-login:hover {
            background-color: var(--primary-black);
            color: var(--primary-white);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-register {
            background-color: var(--primary-black);
            color: var(--primary-white);
        }

        .btn-register:hover {
            background-color: #333333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        /* ==================== MOBILE MENU ==================== */
        .navbar-toggler-elegant {
            border: none;
            padding: 0.5rem;
            background: none;
            cursor: pointer;
        }

        .navbar-toggler-elegant:focus {
            box-shadow: none;
        }

        .hamburger {
            width: 28px;
            height: 20px;
            position: relative;
        }

        .hamburger span {
            position: absolute;
            width: 100%;
            height: 2px;
            background-color: var(--primary-black);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .hamburger span:nth-child(1) {
            top: 0;
        }

        .hamburger span:nth-child(2) {
            top: 9px;
        }

        .hamburger span:nth-child(3) {
            top: 18px;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg);
            top: 9px;
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg);
            top: 9px;
        }

        /* ==================== FOOTER ==================== */
        .footer-elegant {
            background-color: var(--dark-bg);
            color: var(--primary-white);
            padding: 4rem 0 2rem;
            margin-top: 0rem;
        }

        .footer-logo-wrapper {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .footer-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .footer-brand-name {
            font-family: var(--playfair);
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--primary-white);
            margin: 0;
            line-height: 1;
        }

        .footer-tagline {
            font-family: var(--montserrat);
            font-size: 0.65rem;
            color: rgba(255, 255, 255, 0.7);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 0;
            margin-top: 4px;
        }

        .footer-description {
            font-family: var(--montserrat);
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        .footer-title {
            font-family: var(--playfair);
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--primary-white);
            margin-bottom: 1.5rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-link {
            font-family: var(--montserrat);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-link:hover {
            color: var(--primary-white);
            padding-left: 5px;
        }

        .footer-contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            font-family: var(--montserrat);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        .footer-contact-icon {
            width: 20px;
            text-align: center;
        }

        .footer-divider {
            border: none;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.1);
            margin: 3rem 0;
        }

        .footer-bottom {
            font-family: var(--montserrat);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background-color: var(--primary-white);
            color: var(--dark-bg);
            border-color: var(--primary-white);
            transform: translateY(-3px);
        }

    /* ==================== RESPONSIVE FIXES ==================== */
/* Fix untuk container di mobile */
@media (max-width: 991px) {
    .navbar-elegant .container,
    .navbar-elegant .container-fluid {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    
    .navbar-container {
        padding: 1rem !important;
    }
    
    /* Navbar collapse - pastikan vertikal */
    .navbar-collapse {
        background-color: var(--primary-white);
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        margin-top: 1rem;
        width: 100%;
        max-height: 80vh;
        overflow-y: auto;
    }
    
    /* Navbar nav - pastikan vertikal */
    .navbar-nav {
        flex-direction: column !important;
        align-items: flex-start !important;
        width: 100%;
    }
    
    .nav-item {
        width: 100%;
    }
    
    .nav-link-elegant {
        margin: 0 !important;
        padding: 0.75rem 1rem !important;
        width: 100%;
        display: block;
    }
    
    .nav-link-elegant::before {
        display: none;
    }
    
    .nav-link-elegant:hover,
    .nav-link-elegant.active {
        background-color: var(--soft-gray);
        border-radius: 8px;
        padding-left: 1rem !important;
    }
    
    /* Nav actions - vertikal stack */
    .nav-actions {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 1rem;
        margin-top: 1.5rem;
        width: 100%;
    }
    
    /* Booking icon - perbaikan posisi */
    .nav-icon {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
    }
    
    /* User dropdown - perbaikan untuk mobile */
    .dropdown {
        width: 100%;
    }
    
    .user-dropdown-toggle {
        width: 100%;
        justify-content: flex-start;
        padding: 0.75rem 1rem;
    }
    
    .dropdown-menu-ivory {
        position: static !important;
        box-shadow: none;
        border: 1px solid var(--border-gray);
        width: 100%;
        margin-top: 0.5rem !important;
    }
    
    /* Auth buttons - full width di mobile */
    .btn-auth {
        width: 100%;
        text-align: center;
        justify-content: center;
        margin: 0.25rem 0;
    }
    
    /* Logo size adjustment untuk mobile */
    .logo-image {
        width: 40px;
        height: 40px;
    }
    
    .brand-name {
        font-size: 1.4rem;
    }
    
    .brand-tagline {
        font-size: 0.55rem;
    }
}

/* Extra small devices */
@media (max-width: 576px) {
    .navbar-elegant .container,
    .navbar-elegant .container-fluid {
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
    }
    
    .navbar-container {
        padding: 0.75rem !important;
    }
    
    .navbar-collapse {
        padding: 1.5rem;
    }
    
    .brand-name {
        font-size: 1.2rem;
    }
    
    .brand-tagline {
        font-size: 0.5rem;
    }
    
    .logo-image {
        width: 35px;
        height: 35px;
    }
    
    /* Space untuk navbar fixed */
    main > div[style*="height: 100px"] {
        height: 80px !important;
    }
}

/* ==================== FOOTER RESPONSIVE FIXES ==================== */
@media (max-width: 991px) {
    .footer-elegant {
        padding: 3rem 0 1.5rem;
    }
    
    .footer-logo-wrapper {
        justify-content: center;
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .footer-logo {
        width: 50px;
        height: 50px;
    }
    
    .footer-brand-name {
        font-size: 1.5rem;
    }
    
    .footer-title {
        text-align: center;
        margin-top: 1.5rem;
    }
    
    .footer-links {
        text-align: center;
    }
    
    .footer-links li {
        display: inline-block;
        margin: 0 0.5rem 0.5rem;
    }
    
    .footer-link {
        padding: 0.5rem;
    }
    
    .footer-contact-item {
        justify-content: center;
        text-align: center;
    }
    
    .social-links {
        justify-content: center !important;
        margin-top: 1rem;
    }
    
    .footer-bottom {
        text-align: center;
        margin-bottom: 1rem;
    }
}

/* Fix untuk layout vertikal di mobile */
@media (max-width: 768px) {
    .footer-elegant .row > div {
        margin-bottom: 2rem;
    }
    
    .footer-elegant .row > div:last-child {
        margin-bottom: 0;
    }
    
    .footer-description {
        text-align: center;
    }
}

/* ==================== NAVBAR HEIGHT FIX ==================== */
/* Tambahkan ini untuk mengatur tinggi navbar yang konsisten */
.navbar-elegant .navbar-container {
    min-height: 90px;
    display: flex;
    align-items: center;
}

@media (max-width: 991px) {
    .navbar-elegant .navbar-container {
        min-height: 70px;
        flex-wrap: wrap;
    }
    
    /* Pastikan toggle button di posisi yang benar */
    .navbar-toggler-elegant {
        order: 2;
        margin-left: auto;
    }
    
    .navbar-brand-elegant {
        order: 1;
    }
    
    .navbar-collapse {
        order: 3;
        flex-basis: 100%;
    }
}

/* ==================== BODY PADDING FIX ==================== */
/* Pastikan konten tidak tertutup navbar */
body {
    padding-top: 0 !important;
}

main {
    min-height: calc(100vh - 400px); /* Sesuaikan dengan tinggi footer */
}

/* ==================== SCROLL BEHAVIOR ==================== */
/* Smooth scroll untuk anchor links */
html {
    scroll-behavior: smooth;
}

/* ==================== DROPDOWN FIX ==================== */
/* Pastikan dropdown tidak overflow di mobile */
@media (max-width: 991px) {
    .dropdown-menu-ivory {
        position: relative !important;
        float: none !important;
        width: 100% !important;
        margin-top: 0.5rem !important;
        border: 1px solid var(--border-gray) !important;
    }
}

/* ==================== ACTIVE STATE FIX ==================== */
/* HAPUS BAGIAN INI SEPENUHNYA karena sudah ada di atas */
/*
.nav-link-elegant.active {
    font-weight: 600;
    color: var(--primary-black) !important;
    position: relative;
}

.nav-link-elegant.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 2px;
    background-color: var(--primary-black);
}

@media (max-width: 991px) {
    .nav-link-elegant.active::after {
        display: none;
    }
    
    .nav-link-elegant.active {
        background-color: var(--soft-gray);
        border-left: 3px solid var(--primary-black);
    }
}
*/

/* Sebagai gantinya, cukup tambahkan ini untuk active state di mobile: */
@media (max-width: 991px) {
    .nav-link-elegant.active {
        font-weight: 600;
        background-color: var(--soft-gray);
        border-left: 3px solid var(--primary-black);
    }
}
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-elegant navbar-expand-lg">
        <div class="container navbar-container">
            <!-- Logo/Brand -->
            <a class="navbar-brand-elegant" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" alt="IvoryAisle Logo" class="logo-image">
                <div class="brand-text">
                    <h1 class="brand-name">IvoryAisle</h1>
                    <p class="brand-tagline">Wedding Venues</p>
                </div>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler-elegant d-lg-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarIvoryAisle" aria-expanded="false" aria-controls="navbarIvoryAisle">
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarIvoryAisle">
                <!-- Navigation Links -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link-elegant {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-elegant {{ request()->routeIs('venues.*') ? 'active' : '' }}"
                            href="{{ route('venues.index') }}">
                            Venues
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-elegant {{ request()->routeIs('about') ? 'active' : '' }}"
                            href="{{ route('about') }}">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-elegant {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">
                            Contact
                        </a>
                    </li>
                </ul>

                <!-- Action Buttons -->
                <div class="nav-actions">
                    @auth
                        <!-- Bookings Icon -->
                        <a href="{{ route('bookings.index') }}" class="nav-icon" title="My Bookings">
                            <i class="fas fa-bookmark"></i>
                            @php
                                $bookingCount = \App\Models\Booking::where('user_id', Auth::id())
                                    ->whereIn('status', ['pending', 'paid', 'approved'])
                                    ->count();
                            @endphp
                            @if($bookingCount > 0)
                                <span class="booking-badge">{{ $bookingCount }}</span>
                            @endif
                        </a>

                        <!-- User Dropdown -->
                        <div class="dropdown">
                            <button class="user-dropdown-toggle dropdown-toggle" type="button" id="userDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-ivory" aria-labelledby="userDropdown">
                                @if(Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item-ivory" href="{{ route('admin.dashboard') }}">
                                            <i class="fas fa-cog"></i>
                                            <span>Admin Panel</span>
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                                        @csrf
                                        <button type="submit" class="dropdown-item-ivory">
                                            <i class="fas fa-sign-out-alt"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-auth btn-login">Login</a>
                        <a href="{{ route('register') }}" class="btn-auth btn-register">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="position: relative; z-index: 1;">
        <!-- Space for fixed navbar -->
        <div style="height: 100px;"></div>

        @if(session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-elegant">
        <div class="container">
            <div class="row">
                <!-- Brand Section -->
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="footer-logo-wrapper">
                        <img src="{{ asset('assets/img/logo-footer.png') }}" alt="IvoryAisle Logo" class="footer-logo">
                        <div>
                            <h2 class="footer-brand-name">IvoryAisle</h2>
                            <p class="footer-tagline">Wedding Venues</p>
                        </div>
                    </div>
                    <p class="footer-description">IvoryAisle is a trusted wedding venue booking platform in Indonesia. We offer a wide selection of venues with complete facilities and hassle-free booking for your perfect wedding day.</p>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li>
                            <a href="{{ route('home') }}" class="footer-link">
                                <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('venues.index') }}" class="footer-link">
                                <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>Venues
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}" class="footer-link">
                                <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>About Us
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="footer-link">
                                <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>Contact
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-4">
                    <h5 class="footer-title">Contact Us</h5>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <span>0813-5259-6694</span>
                    </div>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <span>info@ivoryaisle.com</span>
                    </div>
                    <div class="footer-contact-item">
                        <div class="footer-contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <span>Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>

            <hr class="footer-divider">

            <!-- Footer Bottom -->
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="footer-bottom mb-0">&copy; {{ date('Y') }} IvoryAisle. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="social-links justify-content-center justify-content-md-end">
                        <a href="https://www.instagram.com/sirlynhna._/" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.facebook.com/?locale=id_ID" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="https://x.com/?lang=id" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="https://id.pinterest.com/" class="social-link"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Custom JS -->
    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar-elegant');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle Animation
        document.addEventListener('DOMContentLoaded', function () {
            const toggler = document.querySelector('.navbar-toggler-elegant');
            const hamburger = document.querySelector('.hamburger');

            if (toggler && hamburger) {
                toggler.addEventListener('click', function () {
                    hamburger.classList.toggle('active');
                });
            }

            // Initialize Bootstrap dropdowns
            if (typeof bootstrap !== 'undefined') {
                const dropdowns = document.querySelectorAll('.dropdown-toggle');
                dropdowns.forEach(dropdown => {
                    new bootstrap.Dropdown(dropdown);
                });
            }

            // Close mobile menu when clicking outside
            document.addEventListener('click', function (event) {
                const isClickInsideNavbar = event.target.closest('.navbar');
                const isClickOnToggler = event.target.closest('.navbar-toggler-elegant');

                if (!isClickInsideNavbar && !isClickOnToggler && window.innerWidth < 992) {
                    const navbarCollapse = document.getElementById('navbarIvoryAisle');
                    if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(navbarCollapse, {
                            toggle: false
                        });
                        bsCollapse.hide();
                        if (hamburger) hamburger.classList.remove('active');
                    }
                }
            });

            // Active link highlighting
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link-elegant');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });

        // Fallback if Bootstrap not loaded
        window.addEventListener('load', function () {
            if (typeof bootstrap === 'undefined') {
                console.error('Bootstrap not loaded! Check the path.');

                // Fallback manual dropdown
                document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                    toggle.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const dropdown = this.closest('.dropdown');
                        const menu = dropdown.querySelector('.dropdown-menu');

                        menu.classList.toggle('show');

                        document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                            if (otherMenu !== menu && otherMenu.classList.contains('show')) {
                                otherMenu.classList.remove('show');
                            }
                        });
                    });
                });

                document.addEventListener('click', function (e) {
                    if (!e.target.closest('.dropdown')) {
                        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                            menu.classList.remove('show');
                        });
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>