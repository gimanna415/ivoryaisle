@extends('layouts.app')

@section('title', 'About Us - IvoryAisle')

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
        .hero-title,
        .section-title,
        .story-title,
        .philosophy-title,
        .team-name,
        .cta-title,
        .stat-number,
        .badge-title {
            font-family: var(--playfair) !important;
        }

        p,
        span,
        .hero-subtitle,
        .section-description,
        .philosophy-text,
        .story-text,
        .team-description,
        .cta-description,
        .stat-label,
        .label-text,
        .hero-badge,
        .btn-primary-about,
        .btn-outline-about,
        .badge-text,
        .team-role {
            font-family: var(--montserrat) !important;
        }

        .about-hero {
            position: relative;
            min-height: 70vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('{{ asset('assets/img/aboutt.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content {
            text-align: center;
            color: var(--primary-white);
            padding: 0 20px;
            animation: fadeInUp 1s ease;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 30px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            font-size: 0.813rem;
            font-weight: 500;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 30px;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 300;
            line-height: 1.2;
            margin-bottom: 24px;
            letter-spacing: -2px;
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            font-weight: 300;
            line-height: 1.8;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.95;
        }

        .stats-section {
            padding: 100px 20px;
            background: var(--primary-white);
            overflow-x: auto;
        }

        .stats-grid {
            display: flex;
            justify-content: space-around;
            align-items: center;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
            flex-wrap: nowrap;
            gap: 20px;
        }

        .stat-item {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
            flex: 1;
            min-width: 200px;
        }

        .stat-item.reveal {
            opacity: 1;
            transform: translateY(0);
        }

        .stat-number {
            font-size: 4.5rem;
            font-weight: 300;
            color: var(--primary-black);
            line-height: 1;
            margin-bottom: 16px;
        }

        .stat-label {
            font-size: 0.938rem;
            font-weight: 500;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .stat-divider {
            width: 60px;
            height: 1px;
            background: var(--primary-black);
            margin: 24px auto 0;
            opacity: 0.3;
        }

        .philosophy-section {
            padding: 120px 20px;
            background: var(--soft-gray);
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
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
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 300;
            line-height: 1.3;
            color: var(--primary-black);
            margin-bottom: 24px;
            letter-spacing: -1px;
        }

        .section-description {
            font-size: 1.125rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--text-gray);
            max-width: 700px;
            margin: 0 auto;
        }

        .philosophy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .philosophy-card {
            background: var(--primary-white);
            padding: 60px 40px;
            border: 1px solid var(--border-gray);
            text-align: center;
            transition: var(--transition-smooth);
            opacity: 0;
            transform: translateY(30px);
        }

        .philosophy-card.reveal {
            opacity: 1;
            transform: translateY(0);
        }

        .philosophy-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-black);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .philosophy-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 32px;
            border: 2px solid var(--primary-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--primary-black);
            transition: var(--transition-smooth);
        }

        .philosophy-card:hover .philosophy-icon {
            background: var(--primary-black);
            color: var(--primary-white);
            transform: scale(1.1);
        }

        .philosophy-title {
            font-size: 1.75rem;
            font-weight: 400;
            margin-bottom: 16px;
            color: var(--primary-black);
        }

        .philosophy-text {
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--text-gray);
        }

        .story-section {
            padding: 120px 20px;
            background: var(--primary-white);
        }

        .story-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .story-content {
            opacity: 0;
            transform: translateX(-30px);
            transition: all 0.8s ease;
            position: relative;
        }

        .story-content.reveal {
            opacity: 1;
            transform: translateX(0);
        }

        .story-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 300;
            line-height: 1.3;
            margin-bottom: 32px;
            color: var(--primary-black);
        }

        .story-text {
            font-size: 1.063rem;
            font-weight: 300;
            line-height: 1.9;
            color: var(--text-gray);
            margin-bottom: 24px;
        }

        .story-image-wrapper {
            position: relative;
            opacity: 0;
            transform: translateX(30px);
            transition: all 0.8s ease;
        }

        .story-image-wrapper.reveal {
            opacity: 1;
            transform: translateX(0);
        }

        .story-main-image {
            position: relative;
            overflow: hidden;
        }

        .story-main-image img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .story-image-wrapper:hover .story-main-image img {
            transform: scale(1.05);
        }

        .story-badge {
            position: absolute;
            bottom: -30px;
            right: 40px;
            background: var(--primary-white);
            padding: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 280px;
        }

        .badge-icon {
            font-size: 2.5rem;
            color: var(--primary-black);
            margin-bottom: 16px;
        }

        .badge-title {
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--primary-black);
        }

        .badge-text {
            font-size: 0.938rem;
            color: var(--text-gray);
        }

        .story-mobile-image {
            display: none;
            margin: 40px 0;
            border-radius: 12px;
            overflow: hidden;
        }

        .story-mobile-image img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .team-section {
            padding: 120px 20px;
            background: var(--soft-gray);
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
            margin-top: 60px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .team-card {
            background: var(--primary-white);
            overflow: hidden;
            transition: var(--transition-smooth);
            opacity: 0;
            transform: translateY(30px);
        }

        .team-card.reveal {
            opacity: 1;
            transform: translateY(0);
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        }

        .team-image {
            width: 100%;
            height: 400px;
            overflow: hidden;
        }

        .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
            filter: grayscale(100%);
        }

        .team-card:hover .team-image img {
            transform: scale(1.1);
            filter: grayscale(0%);
        }

        .team-info {
            padding: 40px 32px;
            text-align: center;
        }

        .team-name {
            font-size: 1.75rem;
            font-weight: 400;
            margin-bottom: 8px;
            color: var(--primary-black);
        }

        .team-role {
            font-size: 0.938rem;
            font-weight: 500;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .team-divider {
            width: 60px;
            height: 1px;
            background: var(--primary-black);
            margin: 24px auto;
            opacity: 0.3;
        }

        .team-description {
            font-size: 0.938rem;
            font-weight: 300;
            line-height: 1.7;
            color: var(--text-gray);
            margin-bottom: 24px;
        }

        .team-social {
            display: flex;
            justify-content: center;
            gap: 16px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border-gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-gray);
            transition: var(--transition-smooth);
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--primary-black);
            border-color: var(--primary-black);
            color: var(--primary-white);
            transform: translateY(-3px);
        }

        .cta-section {
            padding: 100px 20px;
            background: var(--primary-black);
            text-align: center;
            color: var(--primary-white);
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 300;
            line-height: 1.3;
            margin-bottom: 24px;
        }

        .cta-description {
            font-size: 1.125rem;
            font-weight: 300;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary-about {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 40px;
            background: var(--primary-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-white);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .btn-primary-about:hover {
            background: transparent;
            color: var(--primary-white);
            transform: translateY(-3px);
        }

        .btn-outline-about {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 40px;
            background: transparent;
            color: var(--primary-white);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .btn-outline-about:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-white);
            transform: translateY(-3px);
            color: var(--primary-white);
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

        @media (max-width: 1200px) {
            .stats-grid {
                gap: 10px;
            }

            .stat-item {
                min-width: 180px;
            }

            .stat-number {
                font-size: 4rem;
            }
        }

        @media (max-width: 991px) {
            .story-grid {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .story-badge {
                position: static;
                margin-top: 30px;
                max-width: 100%;
            }

            .story-image-wrapper {
                display: none;
            }

            .story-mobile-image {
                display: block;
            }

            .stats-grid {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 20px;
                justify-content: flex-start;
            }

            .stat-item {
                flex: 0 0 auto;
                width: 200px;
                min-width: 200px;
            }

            .stats-section::-webkit-scrollbar {
                height: 6px;
            }

            .stats-section::-webkit-scrollbar-track {
                background: var(--border-gray);
                border-radius: 3px;
            }

            .stats-section::-webkit-scrollbar-thumb {
                background: var(--primary-black);
                border-radius: 3px;
            }
        }

        @media (max-width: 768px) {
            .about-hero {
                min-height: 60vh;
            }

            .stats-section,
            .philosophy-section,
            .story-section,
            .team-section,
            .cta-section {
                padding: 80px 20px;
            }

            .stats-grid {
                gap: 30px;
            }

            .stat-number {
                font-size: 3.5rem;
            }

            .philosophy-grid,
            .team-grid {
                gap: 40px;
            }

            .section-header {
                margin-bottom: 60px;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .btn-primary-about,
            .btn-outline-about {
                width: 100%;
                justify-content: center;
            }

            .philosophy-card {
                padding: 40px 24px;
            }

            .team-info {
                padding: 32px 24px;
            }
        }

        @media (max-width: 576px) {
            .stat-item {
                min-width: 160px;
                width: 160px;
            }

            .stat-number {
                font-size: 3rem;
            }

            .stat-label {
                font-size: 0.813rem;
            }

            .story-mobile-image {
                margin: 30px 0;
            }

            .story-mobile-image img {
                height: 250px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                gap: 20px;
            }

            .stat-item {
                min-width: 140px;
                width: 140px;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .hero-title {
                font-size: clamp(2rem, 5vw, 3rem);
            }

            .section-title {
                font-size: clamp(1.75rem, 4vw, 2.5rem);
            }
        }
    </style>

    <section class="about-hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-award"></i>
                <span>Since 2015</span>
            </div>
            <h1 class="hero-title">Crafting Unforgettable Beginnings</h1>
            <p class="hero-subtitle">At IvoryAisle, we believe your wedding venue is more than just a location it's the
                canvas where your love story unfolds.</p>
        </div>
    </section>

    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number" data-count="5000">0</div>
                <div class="stat-label">Weddings Planned</div>
                <div class="stat-divider"></div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="200">0</div>
                <div class="stat-label">Premium Venues</div>
                <div class="stat-divider"></div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="98">0</div>
                <div class="stat-label">Client Satisfaction</div>
                <div class="stat-divider"></div>
            </div>
        </div>
    </section>

    <section class="philosophy-section">
        <div class="section-header">
            <div class="section-label">
                <span class="label-line"></span>
                <span class="label-text">Our Philosophy</span>
                <span class="label-line"></span>
            </div>
            <h2 class="section-title">Our Philosophy</h2>
            <p class="section-description">We approach wedding planning with intentionality, focusing on what truly
                matters authentic connections and meaningful experiences.</p>
        </div>

        <div class="philosophy-grid">
            <div class="philosophy-card">
                <div class="philosophy-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="philosophy-title">Vision</h3>
                <p class="philosophy-text">To redefine wedding planning by focusing on intention over tradition, creating
                    spaces that feel authentically you.</p>
            </div>

            <div class="philosophy-card">
                <div class="philosophy-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3 class="philosophy-title">Mission</h3>
                <p class="philosophy-text">To connect discerning couples with extraordinary venues that tell their unique
                    story through thoughtful curation.</p>
            </div>

            <div class="philosophy-card">
                <div class="philosophy-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="philosophy-title">Promise</h3>
                <p class="philosophy-text">To guide you with expertise and empathy, ensuring every detail reflects your love
                    story and personal style.</p>
            </div>
        </div>
    </section>

    <section class="story-section">
        <div class="story-container">
            <div class="story-grid">
                <div class="story-content">
                    <div class="section-label">
                        <span class="label-line"></span>
                        <span class="label-text">Our Story</span>
                    </div>
                    <h2 class="story-title">The Story Behind IvoryAisle</h2>
                    <p class="story-text">What began as a personal quest for the perfect wedding venue evolved into a
                        passionate mission to simplify the search for others.</p>
                    <p class="story-text">After struggling to find a venue that truly reflected their vision, our founders
                        realized the process needed reimagining. Traditional approaches felt transactional, overlooking the
                        emotional significance of this milestone.</p>

                    <div class="story-mobile-image">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="IvoryAisle Story">
                        <div class="story-badge">
                            <div class="badge-icon">
                                <i class="fas fa-award"></i>
                            </div>
                            <h4 class="badge-title">Award Winning</h4>
                            <p class="badge-text">Best Wedding Platform 2023</p>
                        </div>
                    </div>

                    <p class="story-text">We built IvoryAisle on a simple truth: your venue should feel like an extension of
                        your relationship authentic, meaningful, and uniquely yours.</p>
                </div>

                <div class="story-image-wrapper">
                    <div class="story-main-image">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="IvoryAisle Story">
                    </div>
                    <div class="story-badge">
                        <div class="badge-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4 class="badge-title">Award Winning</h4>
                        <p class="badge-text">Best Wedding Platform 2023</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="team-section">
        <div class="section-header">
            <div class="section-label">
                <span class="label-line"></span>
                <span class="label-text">Our Team</span>
                <span class="label-line"></span>
            </div>
            <h2 class="section-title">The Minds Behind the Magic</h2>
            <p class="section-description">Our team combines expertise with empathy, guiding you with the care your story
                deserves.</p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="team-image">
                    <img src="{{ asset('assets/img/louis partridge.png') }}" alt="Michael Chen">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Louis Partridge</h3>
                    <p class="team-role">Head of Partnerships</p>
                    <div class="team-divider"></div>
                    <p class="team-description">Louis's extensive network and discerning eye for quality ensure our
                        collection features only the most exceptional venues.</p>
                    <div class="team-social">
                        <a href="https://www.instagram.com/louispartridge_/" class="social-link"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://id.linkedin.com/" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="https://mail.google.com/mail/?view=cm&to=example@gmail.com" class="social-link"><i
                                class="far fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="{{ asset('assets/img/zahrah2.png') }}" alt="Sarah Johnson">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Nurazizah Zahrah</h3>
                    <p class="team-role">Founder & Creative Director</p>
                    <div class="team-divider"></div>
                    <p class="team-description">With a background in architecture and event design, Zahrah ensures every
                        venue meets our exacting standards of beauty and functionality.</p>
                    <div class="team-social">
                        <a href="https://www.instagram.com/sirlynhna._/" class="social-link"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://id.linkedin.com/" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="https://mail.google.com/mail/?view=cm&to=example@gmail.com" class="social-link"><i
                                class="far fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-image">
                    <img src="{{ asset('assets/img/zayn malik.png') }}" alt="Elena Rodriguez">
                </div>
                <div class="team-info">
                    <h3 class="team-name">Zayn Malik</h3>
                    <p class="team-role">Client Experience Director</p>
                    <div class="team-divider"></div>
                    <p class="team-description">Zayn's intuitive approach and meticulous attention to detail ensure every
                        couple feels seen, heard, and celebrated throughout their journey.</p>
                    <div class="team-social">
                        <a href="https://www.instagram.com/zayn/" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="https://id.linkedin.com/" class="social-link"><i class="fab fa-linkedin"></i></a>
                        <a href="https://mail.google.com/mail/?view=cm&to=example@gmail.com" class="social-link"><i
                                class="far fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section" style="
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    url('{{ asset('assets/img/aboutt.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        padding: 120px 20px;
        text-align: center;
        color: white;
        position: relative;
    ">
        <div class="cta-content" style="
            max-width: 800px;
            margin: 0 auto;
        ">
            <h2 class="cta-title" style="
                font-family: 'Playfair Display', serif;
                font-size: clamp(2rem, 5vw, 3rem);
                font-weight: 300;
                line-height: 1.3;
                margin-bottom: 24px;
                letter-spacing: -1px;
            ">Begin Your Journey</h2>
            <p class="cta-description" style="
                font-family: 'Montserrat', sans-serif;
                font-size: 1.125rem;
                font-weight: 300;
                line-height: 1.8;
                opacity: 0.9;
                margin-bottom: 40px;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            ">Your perfect venue awaits. Let's craft an experience as unique as your love story.</p>

            <div class="cta-buttons" style="
                display: flex;
                gap: 20px;
                justify-content: center;
                flex-wrap: wrap;
            ">
                <a href="{{ route('venues.index') }}" class="btn-primary-about" style="
                    display: inline-flex;
                    align-items: center;
                    gap: 12px;
                    padding: 16px 40px;
                    background: white;
                    color: black;
                    border: 2px solid white;
                    border-radius: 50px;
                    font-family: 'Montserrat', sans-serif;
                    font-weight: 600;
                    font-size: 0.938rem;
                    text-decoration: none;
                    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                    text-transform: uppercase;
                    letter-spacing: 1px;
                ">
                    <span>Browse Venues</span>
                    <i class="fas fa-arrow-right"></i>
                </a>

                <a href="{{ route('contact') }}" class="btn-outline-about" style="
                    display: inline-flex;
                    align-items: center;
                    gap: 12px;
                    padding: 16px 40px;
                    background: transparent;
                    color: white;
                    border: 2px solid white;
                    border-radius: 50px;
                    font-family: 'Montserrat', sans-serif;
                    font-weight: 600;
                    font-size: 0.938rem;
                    text-decoration: none;
                    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                    text-transform: uppercase;
                    letter-spacing: 1px;
                ">
                    <span>Book a Consultation</span>
                    <i class="fas fa-calendar-check"></i>
                </a>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function animateCounter(element) {
                const target = parseInt(element.getAttribute('data-count'));
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        element.textContent = target.toLocaleString();
                        clearInterval(timer);
                    } else {
                        element.textContent = Math.floor(current).toLocaleString();
                    }
                }, 16);
            }

            const revealElements = document.querySelectorAll('.stat-item, .philosophy-card, .story-content, .story-image-wrapper, .team-card');

            const revealOnScroll = () => {
                revealElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (elementTop < windowHeight * 0.85) {
                        element.classList.add('reveal');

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

            const statsSection = document.querySelector('.stats-section');
            const statsGrid = document.querySelector('.stats-grid');

            function adjustStatsLayout() {
                if (window.innerWidth <= 991) {
                    statsSection.style.overflowX = 'auto';
                    statsGrid.style.flexWrap = 'nowrap';
                } else {
                    statsSection.style.overflowX = 'visible';
                    statsGrid.style.flexWrap = 'nowrap';
                }
            }

            adjustStatsLayout();

            window.addEventListener('resize', adjustStatsLayout);
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

@endsection