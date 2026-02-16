@extends('layouts.app')

@section('title', 'Home - IvoryAisle Wedding Venues')

@section('content')
    <div class="loading-screen" id="loadingScreen">
        <div class="loader">
            <div class="loader-circle"></div>
            <div class="loader-text">IA</div>
        </div>
    </div>

    <section class="hero-section">
        <div class="hero-slider">
            <div class="hero-slide active">
                <img src="{{ asset('assets/img/heroo.jpg') }}" alt="Luxury Wedding Venue">
            </div>
            <div class="hero-slide">
                <img src="{{ asset('assets/img/hero2-wedding.jpg') }}" alt="Wedding Ceremony">
            </div>
            <div class="hero-slide">
                <img src="{{ asset('assets/img/hero3-wedding.jpg') }}" alt="Wedding Reception">
            </div>
        </div>

        <div class="hero-overlay"></div>

        <div class="hero-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="hero-badge">
                            <i class="fas fa-award"></i>
                            <span>Premium Wedding Venues</span>
                        </div>

                        <h1 class="hero-title">
                            Your Perfect Wedding
                            <span class="hero-title-emphasis">Starts Here</span>
                        </h1>

                        <p class="hero-description">
                            Discover Indonesia's most exquisite wedding venues.
                            Elegant spaces crafted for your unforgettable celebration.
                        </p>

                        <div class="hero-actions">
                            <a href="{{ route('venues.index') }}" class="btn-hero-primary">
                                <span>Explore Venues</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="{{ route('contact') }}" class="btn-hero-outline">
                                <i class="fas fa-calendar-check"></i>
                                <span>Book Consultation</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="hero-controls">
            <div class="slider-dots">
                <span class="slider-dot active" data-slide="0"></span>
                <span class="slider-dot" data-slide="1"></span>
                <span class="slider-dot" data-slide="2"></span>
            </div>
        </div>
    </section>

    <section class="about-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="reveal">
                        <div class="section-label">
                            <span class="label-line"></span>
                            <span class="label-text">About IvoryAisle</span>
                        </div>

                        <h2 class="about-title">
                            Crafting Timeless Moments for Your Perfect Day
                        </h2>

                        <p class="about-description">
                            IvoryAisle is Indonesia's premier wedding venue platform, dedicated to
                            connecting couples with the most stunning and elegant venues for their
                            special day.
                        </p>

                        <p class="about-description">
                            We combine traditional charm with modern sophistication, offering
                            curated selections that reflect your unique love story.
                        </p>

                        <div class="about-features">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Curated Selection</h4>
                                    <p>Handpicked premium venues across Indonesia</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Transparent Pricing</h4>
                                    <p>No hidden fees, clear and honest pricing</p>
                                </div>
                            </div>

                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Dedicated Support</h4>
                                    <p>Expert guidance throughout your journey</p>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('about') }}" class="btn-about">
                            <span>Learn More About Us</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-image-wrapper reveal">
                        <div class="about-image">
                            <img src="{{ asset('assets/img/about-wedding.webp') }}" alt="Wedding Venue" class="img-fluid">
                            <div class="about-overlay">
                                <div class="about-stats">
                                    <div class="stat-box">
                                        <div class="stat-number" data-count="150">0</div>
                                        <div class="stat-label">Premium Venues</div>
                                    </div>
                                    <div class="stat-box">
                                        <div class="stat-number" data-count="1200">0</div>
                                        <div class="stat-label">Happy Couples</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="venues-section">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-label centered">
                    <span class="label-line"></span>
                    <span class="label-text">Our Collection</span>
                    <span class="label-line"></span>
                </div>

                <h2 class="section-title">Featured Wedding Venues</h2>
                <p class="section-subtitle">
                    Carefully curated venues that combine elegance, sophistication, and unforgettable experiences
                </p>
            </div>

            <div class="row g-4">
                @foreach($venues as $venue)
                    <div class="col-lg-4 col-md-6">
                        <div class="venue-card reveal">
                            <div class="venue-image-container">
                                <img src="{{ asset('storage/' . $venue->image) }}" alt="{{ $venue->name }}" class="venue-image">
                                <div class="venue-overlay">
                                    <a href="{{ route('venues.show', $venue->id) }}" class="btn-view-venue">
                                        <span>View Details</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="venue-content">
                                <div class="venue-header">
                                    <h3 class="venue-name">{{ $venue->name }}</h3>
                                    <div class="venue-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>{{ $venue->location }}</span>
                                    </div>
                                </div>

                                <div class="venue-divider"></div>

                                <div class="venue-details">
                                    <div class="detail-item">
                                        <i class="fas fa-users"></i>
                                        <span>{{ $venue->capacity }} Guests</span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-building"></i>
                                        <span>{{ $venue->type ?? 'Various' }}</span>
                                    </div>
                                </div>

                                <div class="venue-footer">
                                    <div class="venue-price">
                                        <span class="price-label">Starting from</span>
                                        <span class="price-amount">Rp {{ number_format($venue->price / 1000000, 1) }}M</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-5 reveal">
                <a href="{{ route('venues.index') }}" class="btn-view-all">
                    <span>View All Venues</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="process-section">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-label centered">
                    <span class="label-line"></span>
                    <span class="label-text">How It Works</span>
                    <span class="label-line"></span>
                </div>

                <h2 class="section-title">Simple & Seamless Process</h2>
                <p class="section-subtitle">
                    Four effortless steps from dream to reality
                </p>
            </div>

            <div class="process-timeline d-flex justify-content-between">
                <div class="process-step reveal">
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="step-title">Discover</h3>
                        <p class="step-description">
                            Browse our curated collection of premium wedding venues
                        </p>
                    </div>
                </div>

                <div class="process-step reveal">
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="step-title">Select</h3>
                        <p class="step-description">
                            Choose your perfect venue and customize your package
                        </p>
                    </div>
                </div>

                <div class="process-step reveal">
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="step-title">Secure</h3>
                        <p class="step-description">
                            Complete booking with our secure payment process
                        </p>
                    </div>
                </div>

                <div class="process-step reveal">
                    <div class="step-content">
                        <div class="step-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="step-title">Celebrate</h3>
                        <p class="step-description">
                            Enjoy your perfect wedding with our support team
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <img src="{{ asset('assets/img/cta.jpg') }}" alt="CTA Background"
            style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:1;">
        <div class="container">
            <div class="cta-content reveal">
                <h2 class="cta-title">Ready to Begin Your Forever Story?</h2>
                <p class="cta-description">
                    Schedule a consultation with our wedding specialists and start planning your perfect day
                </p>
                <a href="{{ route('contact') }}" class="btn-cta">
                    <i class="fas fa-calendar-check"></i>
                    <span>Book Free Consultation</span>
                </a>
            </div>
        </div>
    </section>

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

        .loading-screen {
            position: fixed;
            inset: 0;
            background: var(--primary-white);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }

        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            position: relative;
            width: 80px;
            height: 80px;
        }

        .loader-circle {
            position: absolute;
            width: 100%;
            height: 100%;
            border: 3px solid var(--border-gray);
            border-top-color: var(--primary-black);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loader-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-family: var(--playfair);
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-black);
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .hero-section {
            position: relative;
            height: 100vh;
            min-height: 700px;
            overflow: hidden;
        }

        .hero-slider {
            position: absolute;
            inset: 0;
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.5);
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.3) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.5rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            color: var(--primary-white);
            font-family: var(--montserrat);
            font-size: 0.813rem;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 2rem;
            animation: fadeInDown 1s ease;
        }

        .hero-title {
            font-family: var(--playfair);
            font-size: clamp(2.5rem, 7vw, 5rem);
            font-weight: 400;
            line-height: 1.15;
            color: var(--primary-white);
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .hero-title-emphasis {
            display: block;
            font-weight: 600;
        }

        .hero-description {
            font-family: var(--montserrat);
            font-size: clamp(1rem, 2vw, 1.15rem);
            font-weight: 300;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
            max-width: 600px;
            margin-bottom: 3rem;
            animation: fadeInUp 1s ease 0.4s both;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            animation: fadeInUp 1s ease 0.6s both;
        }

        .btn-hero-primary {
            padding: 1rem 2.5rem;
            background: var(--primary-white);
            color: var(--primary-black);
            border: none;
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 0.938rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .btn-hero-primary:hover {
            background: var(--primary-black);
            color: var(--primary-white);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-hero-outline {
            padding: 1rem 2.5rem;
            background: transparent;
            color: var(--primary-white);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 0.938rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            backdrop-filter: blur(10px);
        }

        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-white);
            color: var(--primary-white);
            transform: translateY(-3px);
        }

        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            z-index: 3;
            animation: bounce 2s infinite;
            color: rgba(255, 255, 255, 0.7);
            font-size: 2rem;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(10px);
            }
        }

        .hero-controls {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
        }

        .slider-dots {
            display: flex;
            gap: 0.75rem;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .slider-dot.active {
            background: var(--primary-white);
            transform: scale(1.2);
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

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .about-section {
            padding: 120px 0;
            background: var(--primary-white);
        }

        .section-label {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .section-label.centered {
            justify-content: center;
        }

        .label-line {
            width: 40px;
            height: 1px;
            background: var(--primary-black);
        }

        .label-text {
            font-family: var(--montserrat);
            font-size: 0.813rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-gray);
        }

        .about-title {
            font-family: var(--playfair);
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 400;
            line-height: 1.3;
            color: var(--primary-black);
            margin-bottom: 1.5rem;
        }

        .about-description {
            font-family: var(--montserrat);
            font-size: 1.063rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--text-gray);
            margin-bottom: 1.5rem;
        }

        .about-features {
            margin: 3rem 0;
        }

        .feature-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .feature-icon {
            width: 24px;
            height: 24px;
            border: 2px solid var(--primary-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.75rem;
            color: var(--primary-black);
        }

        .feature-content h4 {
            font-family: var(--montserrat);
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-black);
            margin-bottom: 0.25rem;
        }

        .feature-content p {
            font-family: var(--montserrat);
            font-size: 0.938rem;
            font-weight: 300;
            color: var(--text-gray);
            margin: 0;
        }

        .btn-about {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 2rem;
            background: var(--primary-black);
            color: var(--primary-white);
            border: none;
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-about:hover {
            background: var(--dark-bg);
            color: var(--primary-white);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .about-image-wrapper {
            position: relative;
        }

        .about-image {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        .about-overlay {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            right: 2rem;
        }

        .about-stats {
            display: flex;
            gap: 2rem;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 2rem;
            border-radius: 12px;
            text-align: center;
        }

        .stat-number {
            font-family: var(--playfair);
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--primary-black);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-family: var(--montserrat);
            font-size: 0.813rem;
            font-weight: 500;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .venues-section {
            padding: 120px 0;
            background: var(--soft-gray);
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-family: var(--playfair);
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 400;
            color: var(--primary-black);
            margin-bottom: 1rem;
        }

        .section-subtitle {
            font-family: var(--montserrat);
            font-size: 1.063rem;
            font-weight: 300;
            line-height: 1.7;
            color: var(--text-gray);
            max-width: 700px;
            margin: 0 auto;
        }

        .venue-card {
            background: var(--primary-white);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .venue-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .venue-image-container {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .venue-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .venue-card:hover .venue-image {
            transform: scale(1.1);
        }

        .venue-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .venue-card:hover .venue-overlay {
            opacity: 1;
        }

        .btn-view-venue {
            padding: 0.875rem 2rem;
            background: var(--primary-white);
            color: var(--primary-black);
            border: none;
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .btn-view-venue:hover {
            transform: scale(1.05);
        }

        .venue-content {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .venue-header {
            margin-bottom: 1rem;
        }

        .venue-name {
            font-family: var(--playfair);
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 0.5rem;
        }

        .venue-location {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-family: var(--montserrat);
            font-size: 0.938rem;
            color: var(--text-gray);
        }

        .venue-divider {
            height: 1px;
            background: var(--border-gray);
            margin: 1rem 0;
        }

        .venue-details {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-family: var(--montserrat);
            font-size: 0.938rem;
            color: var(--text-gray);
        }

        .detail-item i {
            width: 18px;
            text-align: center;
            color: var(--primary-black);
        }

        .venue-footer {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border-gray);
        }

        .venue-price {
            display: flex;
            flex-direction: column;
        }

        .price-label {
            font-family: var(--montserrat);
            font-size: 0.813rem;
            font-weight: 400;
            color: var(--text-gray);
            margin-bottom: 0.25rem;
        }

        .price-amount {
            font-family: var(--playfair);
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--primary-black);
        }

        .btn-view-all {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2.5rem;
            background: var(--primary-black);
            color: var(--primary-white);
            border: 2px solid var(--primary-black);
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-view-all:hover {
            background: transparent;
            color: var(--primary-black);
            transform: translateY(-2px);
        }

        .process-section {
            padding: 120px 0;
            background: var(--primary-white);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-label.centered {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .label-line {
            width: 40px;
            height: 1px;
            background: var(--border-gray);
        }

        .label-text {
            font-family: var(--montserrat);
            font-size: 14px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-gray);
            font-weight: 400;
        }

        .section-title {
            font-family: var(--playfair);
            font-size: 3.5rem;
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .section-subtitle {
            font-family: var(--montserrat);
            font-size: 1.125rem;
            font-weight: 300;
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .process-timeline {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            gap: 30px;
        }

        .process-step {
            flex: 0 0 264px;
            width: 264px;
            height: 284.85px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .step-number {
            font-family: var(--playfair);
            font-size: 5rem;
            font-weight: 300;
            color: var(--border-gray);
            line-height: 1;
            margin-bottom: 1rem;
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
        }

        .step-content {
            background: var(--primary-white);
            padding: 2rem 1.5rem;
            border: 2px solid var(--border-gray);
            border-radius: 12px;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .process-step:hover .step-content {
            border-color: var(--primary-black);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .step-icon {
            width: 80px;
            height: 80px;
            background: var(--primary-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--primary-white);
            font-size: 1.75rem;
            transition: all 0.3s ease;
            position: relative;
            z-index: 3;
        }

        .process-step:hover .step-icon {
            transform: scale(1.1);
        }

        .step-title {
            font-family: var(--playfair);
            font-size: 1.5rem;
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 0.75rem;
        }

        .step-description {
            font-family: var(--montserrat);
            font-size: 0.938rem;
            font-weight: 300;
            line-height: 1.6;
            color: var(--text-gray);
            margin: 0;
            max-width: 200px;
        }

        .process-line {
            position: absolute;
            top: 8rem;
            left: 132px;
            right: 132px;
            height: 2px;
            background: var(--border-gray);
            z-index: 1;
        }

        @media (max-width: 992px) {
            .process-section {
                padding: 80px 0;
            }

            .section-title {
                font-size: 2.75rem;
            }
        }

        @media (max-width: 768px) {
            .process-timeline {
                flex-direction: column;
                align-items: center;
                gap: 60px;
                max-width: 468.4px;
                margin: 0 auto;
            }

            .process-step {
                flex: 0 0 auto;
                width: 100%;
                max-width: 468.4px;
                height: 236.817px;
                padding: 0 20px;
            }

            .step-content {
                padding: 2rem;
                flex-direction: row;
                text-align: left;
                justify-content: flex-start;
                gap: 30px;
            }

            .step-icon {
                flex-shrink: 0;
                margin: 0;
                width: 70px;
                height: 70px;
            }

            .step-text {
                flex: 1;
                text-align: left;
            }

            .step-number {
                top: -70px;
                font-size: 4rem;
            }

            .step-title {
                text-align: left;
                margin-bottom: 0.5rem;
            }

            .step-description {
                max-width: none;
                text-align: left;
                font-size: 0.875rem;
            }

            .process-line {
                display: none;
            }

            .section-header {
                margin-bottom: 60px;
            }

            .section-title {
                font-size: 2.25rem;
            }

            .section-subtitle {
                font-size: 1rem;
                padding: 0 20px;
            }
        }

        @media (max-width: 480px) {
            .process-step {
                height: auto;
                min-height: 236.817px;
            }

            .step-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
                padding: 1.5rem;
            }

            .step-icon {
                margin: 0 auto 1rem;
            }

            .step-text {
                text-align: center;
            }

            .step-title {
                text-align: center;
            }

            .step-description {
                text-align: center;
            }

            .process-timeline {
                max-width: 100%;
                padding: 0 15px;
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .cta-section {
            position: relative;
            padding: 120px 0 0;
            background: var(--primary-black);
            color: var(--primary-white);
            text-align: center;
            overflow: hidden;
            margin-bottom: 0;
        }

        .cta-section img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
            opacity: 0.3;
            filter: brightness(0.5);
        }

        .cta-section .container {
            position: relative;
            z-index: 2;
            padding-bottom: 120px;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .cta-title {
            font-family: var(--playfair);
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 400;
            line-height: 1.3;
            color: var(--primary-white);
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .cta-description {
            font-family: var(--montserrat);
            font-size: 1.125rem;
            font-weight: 300;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem 3rem;
            background: var(--primary-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-white);
            border-radius: 50px;
            font-family: var(--montserrat);
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .btn-cta:hover {
            background: transparent;
            color: var(--primary-white);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.2);
        }

        .footer-elegant {
            background-color: var(--dark-bg);
            color: var(--primary-white);
            padding: 4rem 0 2rem;
            margin-top: 0;
        }

        @media (max-width: 991px) {
            .cta-section {
                padding: 80px 0 0;
            }

            .cta-section .container {
                padding-bottom: 80px;
            }

            .cta-section img {
                opacity: 0.25;
            }

            .footer-elegant {
                padding: 3rem 0 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .cta-section {
                padding: 60px 0 0;
            }

            .cta-section .container {
                padding-bottom: 60px;
            }

            .btn-cta {
                padding: 1rem 2rem;
                font-size: 0.938rem;
            }

            .footer-elegant {
                padding: 2.5rem 0 1rem;
            }
        }

        @media (max-width: 576px) {
            .cta-section {
                padding: 50px 20px 0;
            }

            .cta-section .container {
                padding-bottom: 50px;
            }

            .cta-description {
                font-size: 1rem;
            }

            .cta-section img {
                opacity: 0.2;
            }

            .footer-elegant {
                padding: 2rem 0 1rem;
            }
        }

        .process-section {
            margin-bottom: 0 !important;
        }

        main {
            padding-bottom: 0;
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 991px) {

            .about-section,
            .venues-section,
            .process-section,
            .cta-section {
                padding: 80px 0;
            }

            .hero-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn-hero-primary,
            .btn-hero-outline {
                width: 100%;
                justify-content: center;
            }

            .about-stats {
                flex-direction: column;
                gap: 1rem;
            }

            .stat-box {
                width: 100%;
            }

            .process-timeline {
                flex-direction: column;
                gap: 3rem;
            }

            .process-line {
                display: none;
            }

            .step-number {
                font-size: 3rem;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                min-height: 600px;
            }

            .scroll-indicator {
                display: none;
            }

            .hero-controls {
                bottom: 2rem;
            }

            .section-label {
                gap: 0.5rem;
            }

            .label-line {
                width: 20px;
            }

            .about-features {
                margin: 2rem 0;
            }
        }

        @media (max-width: 576px) {

            .about-section,
            .venues-section,
            .process-section,
            .cta-section {
                padding: 60px 0;
            }

            .section-header {
                margin-bottom: 3rem;
            }
        }

        .process-timeline {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
        }

        .process-step {
            flex: 1 1 calc(25% - 20px);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        @media (max-width: 991px) {
            .process-step {
                flex: 1 1 calc(50% - 20px);
            }
        }

        @media (max-width: 576px) {
            .process-step {
                flex: 1 1 100%;
            }

            .step-content {
                margin: 0 auto;
                text-align: center;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loadingScreen = document.getElementById('loadingScreen');

            window.addEventListener('load', function () {
                setTimeout(() => {
                    loadingScreen.classList.add('hidden');
                }, 1000);
            });

            let currentSlide = 0;
            const slides = document.querySelectorAll('.hero-slide');
            const dots = document.querySelectorAll('.slider-dot');

            function showSlide(index) {
                slides.forEach(s => s.classList.remove('active'));
                dots.forEach(d => d.classList.remove('active'));

                currentSlide = (index + slides.length) % slides.length;
                slides[currentSlide].classList.add('active');
                dots[currentSlide].classList.add('active');
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => showSlide(index));
            });

            setInterval(() => showSlide(currentSlide + 1), 5000);

            function animateCounter(element) {
                const target = parseInt(element.getAttribute('data-count'));
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        element.textContent = target;
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current);
                    }
                }, 16);
            }

            const revealElements = document.querySelectorAll('.reveal');

            const revealOnScroll = () => {
                revealElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (elementTop < windowHeight * 0.85) {
                        element.classList.add('active');

                        const statNumbers = element.querySelectorAll('.stat-number[data-count]');
                        statNumbers.forEach(stat => {
                            if (!stat.classList.contains('animated')) {
                                stat.classList.add('animated');
                                animateCounter(stat);
                            }
                        });
                    }
                });
            };

            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll();

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        const offsetTop = target.offsetTop - 100;
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
@endsection