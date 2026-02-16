@extends('layouts.app')

@section('title', 'Contact Us - IvoryAisle')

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
        .section-title {
            font-family: var(--playfair) !important;
        }

        p,
        span,
        label,
        input,
        textarea,
        button,
        .section-description {
            font-family: var(--montserrat) !important;
        }

        .contact-hero {
            position: relative;
            min-height: 60vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('{{ asset('assets/img/cta.jpg') }}');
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
            font-size: clamp(2.5rem, 6vw, 4rem);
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

        .contact-section {
            padding: 120px 20px;
            background: var(--primary-white);
        }

        .contact-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 80px;
            align-items: start;
        }

        .contact-info-wrapper {
            position: sticky;
            top: 100px;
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
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 300;
            line-height: 1.3;
            color: var(--primary-black);
            margin-bottom: 24px;
            letter-spacing: -1px;
        }

        .section-description {
            font-size: 1.063rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--text-gray);
            margin-bottom: 40px;
        }

        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .contact-info-item {
            display: flex;
            gap: 20px;
            opacity: 0;
            transform: translateX(-30px);
            transition: all 0.6s ease;
        }

        .contact-info-item.reveal {
            opacity: 1;
            transform: translateX(0);
        }

        .info-icon {
            width: 60px;
            height: 60px;
            min-width: 60px;
            border: 2px solid var(--primary-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-black);
            transition: var(--transition-smooth);
        }

        .contact-info-item:hover .info-icon {
            background: var(--primary-black);
            color: var(--primary-white);
            transform: scale(1.1);
        }

        .info-content h3 {
            font-size: 1.25rem;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--primary-black);
        }

        .info-content p {
            font-size: 1rem;
            font-weight: 300;
            color: var(--text-gray);
            line-height: 1.7;
        }

        .info-content a {
            color: var(--text-gray);
            text-decoration: none;
            transition: var(--transition-smooth);
        }

        .info-content a:hover {
            color: var(--primary-black);
        }

        .social-links {
            display: flex;
            gap: 16px;
            margin-top: 40px;
        }

        .social-link {
            width: 48px;
            height: 48px;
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

        .contact-form-wrapper {
            background: var(--soft-gray);
            padding: 60px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .contact-form-wrapper.reveal {
            opacity: 1;
            transform: translateY(0);
        }

        .form-group {
            margin-bottom: 32px;
        }

        .form-group label {
            display: block;
            font-size: 0.938rem;
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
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
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--primary-black);
        }

        .form-group textarea {
            min-height: 200px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .btn-submit {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 48px;
            background: var(--primary-black);
            color: var(--primary-white);
            border: 2px solid var(--primary-black);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.938rem;
            text-decoration: none;
            transition: var(--transition-smooth);
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit:hover {
            background: transparent;
            color: var(--primary-black);
            transform: translateY(-3px);
        }

        .success-message {
            display: none;
            padding: 24px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            color: #155724;
            margin-bottom: 24px;
            text-align: center;
        }

        .success-message.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        .btn-submit.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-submit.loading .btn-text {
            display: none;
        }

        .btn-submit.loading::after {
            content: "Sending...";
            display: inline-block;
        }

        .map-section {
            padding: 0;
            background: var(--primary-white);
        }

        .map-container {
            width: 100%;
            height: 500px;
            background: var(--soft-gray);
            position: relative;
            overflow: hidden;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
            filter: grayscale(100%);
            transition: var(--transition-smooth);
        }

        .map-container:hover iframe {
            filter: grayscale(0%);
        }

        .faq-section {
            padding: 120px 20px;
            background: var(--soft-gray);
        }

        .faq-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .faq-item {
            background: var(--primary-white);
            margin-bottom: 16px;
            border: 1px solid var(--border-gray);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .faq-item.reveal {
            opacity: 1;
            transform: translateY(0);
        }

        .faq-question {
            padding: 24px 32px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.125rem;
            font-weight: 500;
            color: var(--primary-black);
            transition: var(--transition-smooth);
        }

        .faq-question:hover {
            background: var(--soft-gray);
        }

        .faq-icon {
            font-size: 1.5rem;
            transition: var(--transition-smooth);
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
        }

        .faq-answer-content {
            padding: 0 32px 24px;
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.8;
            color: var(--text-gray);
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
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
            font-size: clamp(2rem, 5vw, 3rem);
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

        .btn-cta {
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

        .btn-cta:hover {
            background: transparent;
            color: var(--primary-white);
            transform: translateY(-3px);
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

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @media (max-width: 991px) {
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .contact-info-wrapper {
                position: static;
            }

            .contact-form-wrapper {
                padding: 40px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .contact-hero {
                min-height: 50vh;
            }

            .contact-section,
            .faq-section {
                padding: 80px 20px;
            }

            .contact-form-wrapper {
                padding: 32px 24px;
            }

            .map-container {
                height: 400px;
            }

            .faq-question {
                padding: 20px 24px;
                font-size: 1rem;
            }

            .faq-answer-content {
                padding: 0 24px 20px;
            }
        }

        @media (max-width: 576px) {
            .social-links {
                justify-content: center;
            }

            .btn-submit {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <section class="contact-hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-envelope"></i>
                <span>Get in Touch</span>
            </div>
            <h1 class="hero-title">Let's Start Your Journey</h1>
            <p class="hero-subtitle">Have questions about finding your perfect venue? Our team is here to guide you every
                step of the way.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-container">
            <div class="contact-grid">
                <div class="contact-info-wrapper">
                    <div class="section-label">
                        <span class="label-line"></span>
                        <span class="label-text">Contact Info</span>
                    </div>
                    <h2 class="section-title">We'd Love to Hear From You</h2>
                    <p class="section-description">Whether you're just beginning your search or ready to book, we're here to
                        help make your wedding vision a reality.</p>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h3>Email Us</h3>
                                <p><a href="mailto:support@ivoryaisle.com">support@ivoryaisle.com</a></p>
                                <p><a href="mailto:info@ivoryaisle.com">info@ivoryaisle.com</a></p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <h3>Call Us</h3>
                                <p><a href="tel:+6281234567890">+62 813-5259-6694</a></p>
                                <p>Mon - Fri: 9:00 AM - 6:00 PM</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h3>Visit Us</h3>
                                <p>Plaza Indonesia, 5th Floor<br>Jl. M.H. Thamrin No.28-30<br>Jakarta 10350, Indonesia</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="info-content">
                                <h3>Office Hours</h3>
                                <p>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                            </div>
                        </div>
                    </div>

                    <div class="social-links">
                        <a href="https://www.instagram.com/" class="social-link" target="_blank"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://www.facebook.com/" class="social-link" target="_blank"><i
                                class="fab fa-facebook"></i></a>
                        <a href="https://twitter.com/" class="social-link" target="_blank"><i
                                class="fab fa-twitter"></i></a>
                        <a href="https://id.linkedin.com/" class="social-link" target="_blank"><i
                                class="fab fa-linkedin"></i></a>
                        <a href="https://www.pinterest.com/" class="social-link" target="_blank"><i
                                class="fab fa-pinterest"></i></a>
                    </div>
                </div>

                <div class="contact-form-wrapper">
                    <div class="success-message" id="successMessage">
                        <i class="fas fa-check-circle" style="font-size: 24px; margin-bottom: 10px;"></i>
                        <h3 style="margin-bottom: 10px;">Message Sent Successfully!</h3>
                        <p>Thank you for contacting us. We will get back to you within 24 hours.</p>
                    </div>

                    <form id="contactForm" action="https://formspree.io/f/mjkvkavj" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input type="text" id="first_name" name="first_name" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="venue_inquiry">Venue Inquiry</option>
                                <option value="booking">Booking Consultation</option>
                                <option value="partnership">Partnership Opportunity</option>
                                <option value="general">General Question</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Your Message *</label>
                            <textarea id="message" name="message" required
                                placeholder="Tell us about your dream wedding..."></textarea>
                        </div>

                        <input type="hidden" name="_subject" value="New Contact Form Submission from IvoryAisle">
                        <input type="hidden" name="_replyto" value="contact@example.com">
                        <input type="hidden" name="_cc" value="admin@example.com">
                        <input type="text" name="_gotcha" style="display:none">

                        <button type="submit" class="btn-submit">
                            <span class="btn-text">Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="map-section">
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6664835246243!2d106.82106831476893!3d-6.176235995524074!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sPlaza%20Indonesia!5e0!3m2!1sen!2sid!4v1633456789012!5m2!1sen!2sid"
                allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <section class="faq-section">
        <div class="faq-container">
            <div class="section-header">
                <div class="section-label">
                    <span class="label-line"></span>
                    <span class="label-text">FAQ</span>
                    <span class="label-line"></span>
                </div>
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-description">Find quick answers to common questions about our services and venue selection
                    process.</p>
            </div>

            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How far in advance should I book a venue?</span>
                        <i class="fas fa-plus faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            We recommend booking your venue 12-18 months in advance for peak wedding season (May-October).
                            However, we also have excellent options available for couples planning on shorter timelines.
                            Contact us to discuss your specific needs.
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What information do I need for my initial consultation?</span>
                        <i class="fas fa-plus faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            We'll want to know your preferred wedding date, estimated guest count, budget range, and any
                            specific venue preferences or requirements. Don't worry if some details aren't finalized we're
                            here to help you figure it all out.
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you charge a fee for your services?</span>
                        <i class="fas fa-plus faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Our initial consultation and venue recommendations are complimentary. If you choose to work with
                            us for full planning services, we offer customized packages based on your specific needs and
                            budget.
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>Can I visit venues before making a decision?</span>
                        <i class="fas fa-plus faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            Absolutely! We encourage venue visits and are happy to arrange tours at your shortlisted
                            locations. We can accompany you to provide expert guidance and help you envision your special
                            day at each venue.
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>What makes IvoryAisle different from other wedding platforms?</span>
                        <i class="fas fa-plus faq-icon"></i>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-content">
                            We combine curated venue selections with personalized service. Every venue in our collection is
                            personally vetted, and we focus on understanding your unique story to recommend spaces that
                            truly reflect your style and values not just what's available.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section" style="
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    url('{{ asset('assets/img/cta.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed; /* Ini yang membuat efek sama seperti hero */
        background-repeat: no-repeat;
        padding: 80px 20px;
        text-align: center;
        color: white;
        position: relative;
        min-height: 50vh;
        display: flex;
        align-items: center;
        justify-content: center;
    ">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Find Your Perfect Venue?</h2>
            <p class="cta-description">Explore our curated collection of extraordinary spaces and begin crafting your dream
                wedding.</p>
            <a href="{{ route('venues.index') }}" class="btn-cta">
                <span>Browse Venues</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const revealElements = document.querySelectorAll('.contact-info-item, .contact-form-wrapper, .faq-item');

            const revealOnScroll = () => {
                revealElements.forEach((element, index) => {
                    const elementTop = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (elementTop < windowHeight * 0.85) {
                        setTimeout(() => {
                            element.classList.add('reveal');
                        }, index * 100);
                    }
                });
            };

            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll();

            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');

                question.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');

                    faqItems.forEach(faq => faq.classList.remove('active'));

                    if (!isActive) {
                        item.classList.add('active');
                    }
                });
            });

            const form = document.getElementById('contactForm');
            const successMessage = document.getElementById('successMessage');
            const submitBtn = form.querySelector('.btn-submit');

            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                submitBtn.classList.add('loading');
                submitBtn.disabled = true;

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'Accept': 'application/json'
                        }
                    });

                    if (response.ok) {
                        successMessage.classList.add('show');
                        form.style.display = 'none';

                        setTimeout(() => {
                            form.reset();
                            form.style.display = 'block';
                            successMessage.classList.remove('show');
                        }, 5000);
                    } else {
                        const data = await response.json();
                        if (data.errors) {
                            alert("Error: " + Object.values(data.errors).join(", "));
                        } else {
                            alert("Oops! There was a problem submitting your form. Please try again.");
                        }
                    }
                } catch (error) {
                    alert("Oops! There was a problem submitting your form. Please try again.");
                } finally {
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                }
            });

            const emailInput = document.getElementById('email');
            emailInput.addEventListener('input', function () {
                document.querySelector('input[name="_replyto"]').value = this.value;
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

@endsection