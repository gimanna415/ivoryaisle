@extends('layouts.app')

@section('title', $venue->name . ' - IvoryAisle')

@section('content')

    <style>
        :root {
            --primary-black: #000000;
            --primary-white: #FFFFFF;
            --soft-gray: #F8F8F8;
            --text-gray: #666666;
            --border-gray: #E5E5E5;
            --dark-bg: #1a1a1a;
            --transition-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --playfair: 'Playfair Display', serif;
            --montserrat: 'Montserrat', sans-serif;
        }

        body {
            font-family: var(--montserrat);
            color: var(--primary-black);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .venue-title,
        .section-title,
        .card-title {
            font-family: var(--playfair) !important;
        }

        p,
        span,
        label,
        input,
        textarea,
        button,
        .venue-info,
        .feature-text {
            font-family: var(--montserrat) !important;
        }

        .breadcrumb-section {
            padding: 40px 20px 20px;
            background: var(--primary-white);
        }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.875rem;
            color: var(--text-gray);
            max-width: 1400px;
            margin: 0 auto;
        }

        .breadcrumb-custom a {
            color: var(--text-gray);
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .breadcrumb-custom a:hover {
            color: var(--primary-black);
        }

        .breadcrumb-custom .separator {
            color: var(--border-gray);
        }

        .breadcrumb-custom .current {
            color: var(--primary-black);
            font-weight: 500;
        }

        .venue-detail-section {
            padding: 40px 20px 120px;
            background: var(--primary-white);
        }

        .venue-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .venue-gallery {
            margin-bottom: 60px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        .main-image-wrapper {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
            border-radius: 0;
            margin-bottom: 16px;
        }

        .main-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .main-image-wrapper:hover img {
            transform: scale(1.05);
        }

        .image-badge {
            position: absolute;
            top: 24px;
            right: 24px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary-black);
        }

        .venue-content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 60px;
            align-items: start;
        }

        .venue-info-wrapper {
            opacity: 0;
            transform: translateX(-30px);
            animation: fadeInLeft 0.8s ease 0.2s forwards;
        }

        .venue-title {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 300;
            line-height: 1.2;
            margin-bottom: 24px;
            letter-spacing: -1px;
            color: var(--primary-black);
        }

        .venue-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            margin-bottom: 40px;
            padding-bottom: 32px;
            border-bottom: 1px solid var(--border-gray);
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .meta-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border: 2px solid var(--primary-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--primary-black);
            transition: var(--transition-smooth);
        }

        .meta-item:hover .meta-icon {
            background: var(--primary-black);
            color: var(--primary-white);
            transform: scale(1.1);
        }

        .meta-content h4 {
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-gray);
            margin-bottom: 4px;
        }

        .meta-content p {
            font-size: 1.125rem;
            font-weight: 500;
            color: var(--primary-black);
            margin: 0;
        }

        .venue-description {
            margin-bottom: 48px;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .label-line {
            width: 40px;
            height: 1px;
            background: var(--primary-black);
        }

        .label-text {
            font-size: 0.813rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--text-gray);
        }

        .section-title {
            font-size: 2rem;
            font-weight: 300;
            margin-bottom: 20px;
            color: var(--primary-black);
        }

        .description-text {
            font-size: 1.063rem;
            font-weight: 300;
            line-height: 1.9;
            color: var(--text-gray);
            margin-bottom: 16px;
        }

        .features-section {
            margin-bottom: 48px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }

        .feature-card {
            background: var(--soft-gray);
            padding: 32px 24px;
            text-align: center;
            transition: var(--transition-smooth);
            border: 1px solid transparent;
        }

        .feature-card:hover {
            background: var(--primary-white);
            border-color: var(--primary-black);
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            border: 2px solid var(--primary-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-black);
            transition: var(--transition-smooth);
        }

        .feature-card:hover .feature-icon {
            background: var(--primary-black);
            color: var(--primary-white);
        }

        .feature-text {
            font-size: 0.938rem;
            font-weight: 500;
            color: var(--primary-black);
        }

        .booking-wrapper {
            position: sticky;
            top: 100px;
            opacity: 0;
            transform: translateX(30px);
            animation: fadeInRight 0.8s ease 0.4s forwards;
        }

        .booking-card {
            background: var(--soft-gray);
            padding: 48px 40px;
            border: 1px solid var(--border-gray);
            transition: var(--transition-smooth);
        }

        .booking-card:hover {
            border-color: var(--primary-black);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .card-title {
            font-size: 1.75rem;
            font-weight: 400;
            margin-bottom: 32px;
            color: var(--primary-black);
        }

        .price-display {
            background: var(--primary-white);
            padding: 24px;
            margin-bottom: 32px;
            text-align: center;
            border: 1px solid var(--border-gray);
        }

        .price-label {
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-gray);
            margin-bottom: 8px;
        }

        .price-amount {
            font-size: 2.5rem;
            font-weight: 300;
            color: var(--primary-black);
            font-family: var(--playfair) !important;
        }

        .price-period {
            font-size: 0.938rem;
            color: var(--text-gray);
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-size: 0.813rem;
            font-weight: 600;
            color: var(--primary-black);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--border-gray);
            background: var(--primary-white);
            font-size: 1rem;
            font-weight: 300;
            color: var(--primary-black);
            transition: var(--transition-smooth);
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-black);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .total-price-wrapper {
            background: var(--primary-black);
            color: var(--primary-white);
            padding: 24px;
            margin-bottom: 24px;
            text-align: center;
        }

        .total-label {
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
            opacity: 0.8;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 300;
            font-family: var(--playfair) !important;
        }

        .btn-book {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 18px;
            background: var(--primary-black);
            color: var(--primary-white);
            border: 2px solid var(--primary-black);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.938rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: var(--transition-smooth);
        }

        .btn-book:hover {
            background: transparent;
            color: var(--primary-black);
            transform: translateY(-3px);
        }

        .login-alert {
            background: var(--soft-gray);
            padding: 32px;
            text-align: center;
            border: 2px dashed var(--border-gray);
        }

        .login-alert i {
            font-size: 3rem;
            color: var(--primary-black);
            margin-bottom: 16px;
        }

        .login-alert h4 {
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 16px;
            color: var(--primary-black);
        }

        .login-alert p {
            font-size: 1rem;
            color: var(--text-gray);
            margin-bottom: 24px;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 32px;
            background: var(--primary-black);
            color: var(--primary-white);
            border: 2px solid var(--primary-black);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition-smooth);
        }

        .btn-login:hover {
            background: transparent;
            color: var(--primary-black);
            transform: translateY(-3px);
        }

        .additional-info {
            margin-top: 60px;
            padding-top: 48px;
            border-top: 1px solid var(--border-gray);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .info-card {
            background: var(--soft-gray);
            padding: 40px 32px;
            border: 1px solid transparent;
            transition: var(--transition-smooth);
        }

        .info-card:hover {
            background: var(--primary-white);
            border-color: var(--primary-black);
        }

        .info-card h4 {
            font-size: 1.25rem;
            font-weight: 500;
            margin-bottom: 16px;
            color: var(--primary-black);
        }

        .info-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-card li {
            padding: 8px 0;
            font-size: 0.938rem;
            color: var(--text-gray);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .info-card li i {
            color: var(--primary-black);
            font-size: 1rem;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 1200px) {
            .venue-content-grid {
                gap: 40px;
            }
        }

        @media (max-width: 991px) {
            .venue-content-grid {
                grid-template-columns: 1fr;
            }

            .booking-wrapper {
                position: static;
            }

            .main-image-wrapper {
                height: 500px;
            }

            .venue-meta {
                gap: 24px;
            }
        }

        @media (max-width: 768px) {
            .venue-detail-section {
                padding: 40px 20px 80px;
            }

            .main-image-wrapper {
                height: 400px;
                border-radius: 0;
            }

            .venue-gallery {
                margin-bottom: 40px;
            }

            .booking-card {
                padding: 32px 24px;
            }

            .venue-title {
                font-size: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 24px;
            }
        }

        @media (max-width: 576px) {
            .main-image-wrapper {
                height: 300px;
            }

            .venue-meta {
                flex-direction: column;
                gap: 20px;
            }

            .meta-item {
                width: 100%;
            }

            .price-amount {
                font-size: 2rem;
            }

            .total-amount {
                font-size: 1.75rem;
            }
        }
    </style>

   <!-- Back Button -->
<section class="breadcrumb-section">
    <div class="breadcrumb-custom">
        <a href="{{ url()->previous() ?: route('venues.index') }}"
 class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</section>


    <!-- Venue Detail -->
    <section class="venue-detail-section">
        <div class="venue-container">
            <!-- Image Gallery -->
            <div class="venue-gallery">
                <div class="main-image-wrapper">
                    <img src="{{ $venue->image ? asset('storage/' . $venue->image) : 'https://images.unsplash.com/photo-1519167758481-83f29da8ae8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80' }}"
                        alt="{{ $venue->name }}">
                    <div class="image-badge">
                        <i class="fas fa-star"></i> Featured
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="venue-content-grid">
                <!-- Venue Information -->
                <div class="venue-info-wrapper">
                    <h1 class="venue-title">{{ $venue->name }}</h1>

                    <!-- Meta Information -->
                    <div class="venue-meta">
                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="meta-content">
                                <h4>Location</h4>
                                <p>{{ $venue->location }}</p>
                            </div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="meta-content">
                                <h4>Capacity</h4>
                                <p>{{ $venue->capacity }} Guests</p>
                            </div>
                        </div>

                        <div class="meta-item">
                            <div class="meta-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="meta-content">
                                <h4>Starting Price</h4>
                                <p>Rp {{ number_format($venue->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="venue-description">
                        <div class="section-label">
                            <span class="label-line"></span>
                            <span class="label-text">About This Venue</span>
                        </div>
                        <h2 class="section-title">Description</h2>
                        <p class="description-text">{{ $venue->description }}</p>
                    </div>

                    <!-- Features -->
                    <div class="features-section">
                        <div class="section-label">
                            <span class="label-line"></span>
                            <span class="label-text">Venue Features</span>
                        </div>
                        <h2 class="section-title">What's Included</h2>

                        <div class="features-grid">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-wifi"></i>
                                </div>
                                <p class="feature-text">Free WiFi</p>
                            </div>

                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-parking"></i>
                                </div>
                                <p class="feature-text">Parking Available</p>
                            </div>

                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <p class="feature-text">Catering Services</p>
                            </div>

                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-music"></i>
                                </div>
                                <p class="feature-text">Sound System</p>
                            </div>

                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-video"></i>
                                </div>
                                <p class="feature-text">Photography Allowed</p>
                            </div>

                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="fas fa-concierge-bell"></i>
                                </div>
                                <p class="feature-text">Event Coordination</p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="additional-info">
                        <div class="info-grid">
                            <div class="info-card">
                                <h4>Venue Rules</h4>
                                <ul>
                                    <li><i class="fas fa-check-circle"></i> Professional photography allowed</li>
                                    <li><i class="fas fa-check-circle"></i> Decorations permitted</li>
                                    <li><i class="fas fa-check-circle"></i> Outside catering negotiable</li>
                                    <li><i class="fas fa-times-circle"></i> No smoking indoors</li>
                                </ul>
                            </div>

                            <div class="info-card">
                                <h4>Cancellation Policy</h4>
                                <ul>
                                    <li><i class="fas fa-info-circle"></i> Free cancellation up to 30 days</li>
                                    <li><i class="fas fa-info-circle"></i> 50% refund up to 14 days</li>
                                    <li><i class="fas fa-info-circle"></i> No refund within 14 days</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Card -->
                <div class="booking-wrapper">
                    @auth
                        <div class="booking-card">
                            <h3 class="card-title">Book This Venue</h3>

                            <div class="price-display">
                                <p class="price-label">Price Per Night</p>
                                <p class="price-amount">Rp {{ number_format($venue->price, 0, ',', '.') }}</p>
                                <p class="price-period">per night</p>
                            </div>

                            <form action="{{ route('bookings.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="venue_id" value="{{ $venue->id }}">

                                <div class="form-group">
                                    <label for="booking_date">Start Date *</label>
                                    <input type="date" id="booking_date" name="booking_date" required>
                                </div>

                                <div class="form-group">
                                    <label for="duration">Duration (Days) *</label>
                                    <input type="number" id="duration" name="duration" min="1" value="1" required>
                                </div>

                                <div class="form-group">
                                    <label for="notes">Special Requests</label>
                                    <textarea id="notes" name="notes"
                                        placeholder="Let us know if you have any special requirements..."></textarea>
                                </div>

                                <div class="total-price-wrapper">
                                    <p class="total-label">Total Price</p>
                                    <p class="total-amount" id="total_price">Rp {{ number_format($venue->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <button type="submit" class="btn-book">
                                    <i class="fas fa-calendar-check"></i>
                                    <span>Book Now</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="booking-card">
                            <div class="login-alert">
                                <i class="fas fa-lock"></i>
                                <h4>Login Required</h4>
                                <p>Please login to your account to book this beautiful venue.</p>
                                <a href="{{ route('login') }}" class="btn-login">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Login Now</span>
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const durationInput = document.getElementById('duration');
                const totalPriceEl = document.getElementById('total_price');
                const pricePerNight = {{ $venue->price }};

                const bookingDateInput = document.getElementById('booking_date');
                const today = new Date().toISOString().split('T')[0];
                bookingDateInput.setAttribute('min', today);

                function calculateTotal() {
                    const days = parseInt(durationInput.value) || 1;
                    const total = days * pricePerNight;
                    totalPriceEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
                }

                durationInput.addEventListener('input', calculateTotal);

                calculateTotal();
            });
        </script>
    @endauth

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

@endsection