@extends('layouts.app')

@section('title', 'Wedding Venues - IvoryAisle')

@section('content')

    <div class="venue-hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="bi bi-stars"></i>
                <span>Premium Selection</span>
            </div>
            <h1 class="hero-title">Find Your Perfect<br>Wedding Venue</h1>
            <p class="hero-subtitle">{{ $venues->total() }} exquisite venues ready for your celebration</p>
        </div>
    </div>

    <style>
        .venue-hero {
            position: relative;
            min-height: 50vh;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('{{ asset('assets/img/yuu.jpg') }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--pure-white);
            padding: 40px 20px;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
            animation: fadeInUp 1s ease;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            font-size: 0.813rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 300;
            line-height: 1.2;
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .hero-subtitle {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(1rem, 2vw, 1.25rem);
            font-weight: 300;
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .venue-hero {
                min-height: 40vh;
                padding: 30px 20px;
            }

            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .hero-badge {
                padding: 8px 20px;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 480px) {
            .venue-hero {
                min-height: 35vh;
            }

            .hero-title {
                font-size: 1.75rem;
            }

            .hero-subtitle {
                font-size: 0.938rem;
            }
        }
    </style>
    <br>

    <!-- Venues Grid -->
    <div class="container venue-grid-container">
        @if($venues->count() > 0)
            <div class="row g-4">
                @foreach($venues as $venue)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="venue-card">
                            <!-- Image -->
                            <div class="venue-card-image">
                                @if($venue->status == 'available')
                                    <div class="venue-status available">
                                        <i class="bi bi-check-circle"></i>
                                        Available
                                    </div>
                                @else
                                    <div class="venue-status booked">
                                        <i class="bi bi-calendar-x"></i>
                                        Booked
                                    </div>
                                @endif

                                <img src="{{ $venue->image ? asset('storage/' . $venue->image) : 'https://images.unsplash.com/photo-1519167758481-83f29da8fd87?w=600&h=400&fit=crop' }}"
                                    alt="{{ $venue->name }}" class="venue-img">

                                <!-- Price Overlay -->
                                <div class="venue-price-overlay">
                                    <div class="price-tag">
                                        <span class="price-amount">Rp {{ number_format($venue->price / 1000000, 1) }}M</span>
                                        <span class="price-label">per event</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="venue-card-body">
                                <div class="venue-card-header">
                                    <h3 class="venue-card-title">{{ $venue->name }}</h3>
                                    <div class="venue-card-location">
                                        <i class="bi bi-geo-alt"></i>
                                        {{ $venue->location }}
                                    </div>
                                </div>

                                <div class="venue-card-features">
                                    <div class="feature-item">
                                        <i class="bi bi-people"></i>
                                        <span>{{ number_format($venue->capacity) }} guests</span>
                                    </div>
                                    @if($venue->type)
                                        <div class="feature-item">
                                            <i class="bi bi-building"></i>
                                            <span>{{ $venue->type }}</span>
                                        </div>
                                    @endif
                                </div>

                                <p class="venue-card-description">
                                    {{ Str::limit($venue->description, 120) }}
                                </p>

                                <div class="venue-card-footer">
                                    <div class="venue-card-actions">
                                        @auth
                                            @if($venue->status == 'available')
                                                <a href="{{ route('venues.show', $venue->id) }}" class="btn-book-now">
                                                    <i class="bi bi-calendar-check"></i>
                                                    <span>Book Now</span>
                                                </a>
                                            @else
                                                <button class="btn-booked-disabled" disabled>
                                                    <i class="bi bi-calendar-x"></i>
                                                    <span>Booked</span>
                                                </button>
                                            @endif
                                        @else
                                            <a href="{{ route('login') }}" class="btn-login-to-book">
                                                <i class="bi bi-lock"></i>
                                                <span>Login to Book</span>
                                            </a>
                                        @endauth
                                    </div>
                                    <a href="{{ route('venues.show', $venue->id) }}" class="btn-view-details">
                                        <span>View Details</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($venues->hasPages())
                <div class="venue-pagination">
                    <div class="pagination-info">
                        Showing <strong>{{ $venues->firstItem() }} - {{ $venues->lastItem() }}</strong>
                        of <strong>{{ $venues->total() }}</strong> venues
                    </div>

                    <nav class="pagination-nav">
                        @if ($venues->onFirstPage())
                            <span class="pagination-btn disabled">
                                <i class="bi bi-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $venues->previousPageUrl() }}" class="pagination-btn">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        @endif

                        <div class="pagination-pages">
                            @php
                                $current = $venues->currentPage();
                                $last = $venues->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                            @endphp

                            @if($start > 1)
                                <a href="{{ $venues->url(1) }}" class="pagination-page">1</a>
                                @if($start > 2)
                                    <span class="pagination-dots">...</span>
                                @endif
                            @endif

                            @for($i = $start; $i <= $end; $i++)
                                @if($i == $current)
                                    <span class="pagination-page active">{{ $i }}</span>
                                @else
                                    <a href="{{ $venues->url($i) }}" class="pagination-page">{{ $i }}</a>
                                @endif
                            @endfor

                            @if($end < $last)
                                @if($end < $last - 1)
                                    <span class="pagination-dots">...</span>
                                @endif
                                <a href="{{ $venues->url($last) }}" class="pagination-page">{{ $last }}</a>
                            @endif
                        </div>

                        @if ($venues->hasMorePages())
                            <a href="{{ $venues->nextPageUrl() }}" class="pagination-btn">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        @else
                            <span class="pagination-btn disabled">
                                <i class="bi bi-chevron-right"></i>
                            </span>
                        @endif
                    </nav>
                </div>
            @endif

        @else
            <!-- Empty State -->
            <div class="venue-empty-state">
                <div class="empty-icon">
                    <i class="bi bi-buildings"></i>
                </div>
                <h3 class="empty-title">No venues available</h3>
                <p class="empty-message">
                    Check back later for new venue listings
                </p>
            </div>
        @endif
    </div>

    <style>
        :root {
            --primary-black: #0A0A0A;
            --soft-black: #1A1A1A;
            --dark-gray: #2D2D2D;
            --medium-gray: #6B6B6B;
            --light-gray: #D4D4D4;
            --lighter-gray: #F0F0F0;
            --pure-white: #FFFFFF;
            --cream: #FAFAF9;
            --success-green: #10B981;
            --danger-red: #EF4444;

            --font-serif: 'Playfair Display', serif;
            --font-sans: 'Montserrat', sans-serif;

            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.16);

            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .venue-header {
            padding: 100px 0 60px;
            background: linear-gradient(180deg, var(--pure-white) 0%, var(--cream) 100%);
        }

        .venue-main-title {
            font-family: var(--font-serif);
            font-size: 3.5rem;
            font-weight: 400;
            color: var(--primary-black);
            margin-bottom: 1rem;
            line-height: 1.1;
        }

        .venue-subtitle {
            font-size: 1.125rem;
            color: var(--medium-gray);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .venue-grid-container {
            padding-bottom: 100px;
        }

        .venue-card {
            background: var(--pure-white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .venue-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .venue-card-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .venue-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .venue-card:hover .venue-img {
            transform: scale(1.05);
        }

        .venue-status {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 2;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .venue-status.available {
            background: rgba(16, 185, 129, 0.9);
            color: var(--pure-white);
        }

        .venue-status.booked {
            background: rgba(239, 68, 68, 0.9);
            color: var(--pure-white);
        }

        .venue-price-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.5rem;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            z-index: 1;
        }

        .price-tag {
            text-align: right;
            color: var(--pure-white);
        }

        .price-amount {
            font-family: var(--font-serif);
            font-size: 1.75rem;
            font-weight: 600;
            display: block;
            line-height: 1;
        }

        .price-label {
            font-size: 0.75rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .venue-card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .venue-card-header {
            margin-bottom: 1rem;
        }

        .venue-card-title {
            font-family: var(--font-serif);
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .venue-card-location {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--medium-gray);
        }

        .venue-card-features {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--lighter-gray);
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--dark-gray);
        }

        .feature-item i {
            color: var(--medium-gray);
        }

        .venue-card-description {
            font-size: 0.938rem;
            line-height: 1.6;
            color: var(--medium-gray);
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .venue-card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid var(--lighter-gray);
        }

        .venue-card-actions {
            flex-shrink: 0;
        }

        .btn-book-now {
            padding: 0.625rem 1.25rem;
            background: var(--primary-black);
            color: var(--pure-white);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-book-now:hover {
            background: var(--dark-gray);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-booked-disabled {
            padding: 0.625rem 1.25rem;
            background: var(--lighter-gray);
            color: var(--medium-gray);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: not-allowed;
        }

        .btn-login-to-book {
            padding: 0.625rem 1.25rem;
            background: transparent;
            color: var(--primary-black);
            border: 2px solid var(--lighter-gray);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-login-to-book:hover {
            border-color: var(--primary-black);
            background: var(--lighter-gray);
        }

        .btn-view-details {
            color: var(--primary-black);
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            padding: 0.5rem 0;
        }

        .btn-view-details:hover {
            color: var(--dark-gray);
            transform: translateX(5px);
        }

        .venue-pagination {
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 1px solid var(--lighter-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination-info {
            font-size: 0.875rem;
            color: var(--medium-gray);
        }

        .pagination-info strong {
            color: var(--primary-black);
            font-weight: 600;
        }

        .pagination-nav {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .pagination-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--pure-white);
            border: 1px solid var(--lighter-gray);
            border-radius: 8px;
            color: var(--primary-black);
            text-decoration: none;
            transition: var(--transition);
        }

        .pagination-btn:hover:not(.disabled) {
            background: var(--primary-black);
            color: var(--pure-white);
            border-color: var(--primary-black);
        }

        .pagination-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-pages {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pagination-page {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--pure-white);
            border: 1px solid var(--lighter-gray);
            border-radius: 8px;
            color: var(--primary-black);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .pagination-page:hover {
            border-color: var(--primary-black);
        }

        .pagination-page.active {
            background: var(--primary-black);
            color: var(--pure-white);
            border-color: var(--primary-black);
        }

        .pagination-dots {
            color: var(--medium-gray);
            padding: 0 0.25rem;
        }

        .venue-empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--cream);
            border-radius: 16px;
            margin-top: 2rem;
        }

        .empty-icon {
            font-size: 4rem;
            color: var(--light-gray);
            margin-bottom: 1.5rem;
        }

        .empty-title {
            font-family: var(--font-serif);
            font-size: 1.75rem;
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 0.75rem;
        }

        .empty-message {
            font-size: 1.125rem;
            color: var(--medium-gray);
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .venue-header {
                padding: 80px 0 40px;
            }

            .venue-main-title {
                font-size: 2.5rem;
            }

            .venue-card-image {
                height: 220px;
            }

            .venue-pagination {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .venue-card-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }

            .venue-card-actions {
                order: 2;
            }

            .btn-view-details {
                order: 1;
                justify-content: center;
            }

            .pagination-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.venue-card').forEach(card => {
                card.addEventListener('click', function (e) {
                    if (!e.target.closest('.venue-card-actions') &&
                        !e.target.closest('.venue-status') &&
                        !e.target.closest('.btn-view-details') &&
                        !e.target.closest('a[href*="login"]')) {
                        const detailsLink = this.querySelector('.btn-view-details');
                        if (detailsLink) {
                            window.location.href = detailsLink.href;
                        }
                    }
                });
            });

            const venueCards = document.querySelectorAll('.venue-card');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '50px'
            });

            venueCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
@endsection