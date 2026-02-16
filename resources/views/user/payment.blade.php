@extends('layouts.app')

@section('title', 'Payment')

@section('content')
<style>
    :root {
        --primary-black: #000000;
        --primary-white: #FFFFFF;
        --soft-gray: #F8F8F8;
        --medium-gray: #E5E5E5;
        --text-gray: #666666;
        --dark-gray: #333333;
        --border-gray: #DDDDDD;
        --playfair: 'Playfair Display', serif;
        --montserrat: 'Montserrat', sans-serif;
    }

    .payment-container {
        min-height: 80vh;
        background: var(--primary-white);
        padding: 80px 20px;
    }

    .section-header {
        max-width: 1200px;
        margin: 0 auto 60px;
        text-align: center;
    }

    .section-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin-bottom: 24px;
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
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--text-gray);
    }

    .section-title {
        font-family: var(--playfair);
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 300;
        color: var(--primary-black);
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .payment-content {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
    }

    /* Booking Summary Styles */
    .booking-summary-card {
        background: var(--primary-white);
        border: 1px solid var(--border-gray);
        padding: 40px;
        transition: all 0.3s ease;
    }

    .booking-summary-card:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .summary-title {
        font-family: var(--playfair);
        font-size: 1.5rem;
        font-weight: 400;
        color: var(--primary-black);
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-gray);
    }

    .venue-info {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 25px;
    }

    .venue-image {
        width: 120px;
        height: 80px;
        object-fit: cover;
        border-radius: 4px;
    }

    .venue-details h4 {
        font-family: var(--playfair);
        font-size: 1.125rem;
        font-weight: 400;
        color: var(--primary-black);
        margin-bottom: 8px;
    }

    .venue-details p {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        color: var(--text-gray);
        margin: 0;
    }

    .summary-details {
        margin-top: 30px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--soft-gray);
    }

    .summary-label {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        color: var(--text-gray);
    }

    .summary-value {
        font-family: var(--montserrat);
        font-weight: 500;
        color: var(--dark-gray);
    }

    .total-price {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid var(--border-gray);
    }

    .total-label {
        font-family: var(--montserrat);
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-black);
    }

    .total-amount {
        font-family: var(--playfair);
        font-size: 1.75rem;
        font-weight: 400;
        color: var(--primary-black);
    }

    /* Payment Form Styles */
    .payment-form-card {
        background: var(--primary-white);
        border: 1px solid var(--border-gray);
        padding: 40px;
        transition: all 0.3s ease;
    }

    .payment-form-card:hover {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .payment-form-title {
        font-family: var(--playfair);
        font-size: 1.5rem;
        font-weight: 400;
        color: var(--primary-black);
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-gray);
    }

    .form-group {
        margin-bottom: 30px;
    }

    .form-label {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--dark-gray);
        margin-bottom: 15px;
        display: block;
    }

    .payment-methods {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-top: 10px;
    }

    .payment-method-card {
        position: relative;
        cursor: pointer;
    }

    .payment-method-input {
        position: absolute;
        opacity: 0;
    }

    .payment-method-label {
        display: block;
        padding: 25px 20px;
        border: 2px solid var(--border-gray);
        border-radius: 8px;
        text-align: center;
        transition: all 0.3s ease;
        background: var(--primary-white);
        min-height: 120px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .payment-method-label:hover {
        border-color: var(--primary-black);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .payment-method-input:checked + .payment-method-label {
        border-color: var(--primary-black);
        background: var(--soft-gray);
    }

    .payment-method-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        color: var(--dark-gray);
    }

    .payment-method-name {
        font-family: var(--montserrat);
        font-size: 0.938rem;
        font-weight: 600;
        color: var(--dark-gray);
    }

    .payment-method-desc {
        font-family: var(--montserrat);
        font-size: 0.75rem;
        color: var(--text-gray);
        margin-top: 5px;
    }

    .bank-details {
        background: var(--soft-gray);
        padding: 25px;
        border-radius: 8px;
        margin-top: 20px;
        border: 1px solid var(--border-gray);
    }

    .bank-details.hidden {
        display: none;
    }

    .bank-title {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-black);
        margin-bottom: 15px;
    }

    .bank-info {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .bank-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed var(--border-gray);
    }

    .bank-item:last-child {
        border-bottom: none;
    }

    .bank-label {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        color: var(--text-gray);
    }

    .bank-value {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--primary-black);
    }

    .copy-btn {
        background: var(--primary-black);
        color: var(--primary-white);
        border: none;
        padding: 6px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .copy-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    /* Upload Section */
    .upload-section {
        background: var(--soft-gray);
        border: 2px dashed var(--border-gray);
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .upload-section:hover {
        border-color: var(--primary-black);
    }

    .upload-section.dragover {
        background: var(--primary-white);
        border-color: var(--primary-black);
    }

    .upload-icon {
        font-size: 2.5rem;
        color: var(--text-gray);
        margin-bottom: 15px;
    }

    .upload-text h5 {
        font-family: var(--montserrat);
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 8px;
    }

    .upload-text p {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        color: var(--text-gray);
        margin-bottom: 20px;
    }

    .upload-btn {
        background: var(--primary-black);
        color: var(--primary-white);
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-family: var(--montserrat);
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    #fileName {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        color: var(--dark-gray);
        margin-top: 15px;
        font-weight: 500;
    }

    /* Preview Container */
    .preview-container {
        margin-top: 20px;
        text-align: center;
    }

    .preview-container.hidden {
        display: none;
    }

    .preview-container h5 {
        font-family: var(--montserrat);
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 10px;
    }

    .preview-image {
        max-width: 200px;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Terms Checkbox */
    .terms-checkbox {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid var(--border-gray);
    }

    .terms-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-family: var(--montserrat);
        font-size: 0.875rem;
        color: var(--text-gray);
        cursor: pointer;
        line-height: 1.5;
    }

    .terms-label input[type="checkbox"] {
        margin-top: 3px;
    }

    /* Submit Button */
    .btn-submit-payment {
        width: 100%;
        padding: 18px;
        background: var(--primary-black);
        color: var(--primary-white);
        border: 2px solid var(--primary-black);
        border-radius: 50px;
        font-family: var(--montserrat);
        font-size: 0.938rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .btn-submit-payment:hover {
        background: transparent;
        color: var(--primary-black);
        transform: translateY(-3px);
    }

    .terms-notice {
        font-family: var(--montserrat);
        font-size: 0.75rem;
        color: var(--text-gray);
        text-align: center;
        margin-top: 20px;
        line-height: 1.6;
    }

    @media (max-width: 992px) {
        .payment-content {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .payment-methods {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .payment-container {
            padding: 60px 15px;
        }

        .booking-summary-card,
        .payment-form-card {
            padding: 30px 20px;
        }

        .section-header {
            margin-bottom: 40px;
        }

        .venue-info {
            flex-direction: column;
            text-align: center;
        }

        .venue-image {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
        }
    }

    @media (max-width: 576px) {
        .payment-method-label {
            padding: 20px 15px;
        }
    }
</style>

<div class="payment-container">
    <!-- Header Section -->
    <div class="section-header">
        <div class="section-label">
            <span class="label-line"></span>
            <span class="label-text">Complete Your Booking</span>
            <span class="label-line"></span>
        </div>
        <h1 class="section-title">Payment Details</h1>
        <p style="font-family: var(--montserrat); color: var(--text-gray); max-width: 600px; margin: 0 auto;">
            Complete your venue booking by following these simple steps. Choose your preferred payment method and upload the payment proof.
        </p>
    </div>

    @if(!$booking)
        <div style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-exclamation-circle" style="font-size: 4rem; color: #ff4444; margin-bottom: 20px;"></i>
            <h3 style="font-family: var(--playfair); margin-bottom: 15px;">Booking Not Found</h3>
            <p style="font-family: var(--montserrat); color: var(--text-gray); margin-bottom: 30px; max-width: 500px; margin-left: auto; margin-right: auto;">
                The booking you're trying to pay for does not exist or has been cancelled.
            </p>
            <a href="{{ route('bookings.index') }}" style="display: inline-flex; align-items: center; gap: 10px; background: var(--primary-black); color: var(--primary-white); padding: 12px 30px; border-radius: 50px; text-decoration: none; font-family: var(--montserrat); font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Go Back to Bookings
            </a>
        </div>
    @else
        <div class="payment-content">
            <!-- Left Column: Booking Summary -->
            <div class="booking-summary-card">
                <h3 class="summary-title">Booking Summary</h3>
                
                <!-- Venue Information -->
                <div class="venue-info">
                    <img src="{{ $booking->venue->image ? asset('storage/' . $booking->venue->image) : 'https://images.unsplash.com/photo-1519167758481-83f29da8ae8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80' }}" 
                         alt="{{ $booking->venue->name }}" 
                         class="venue-image">
                    <div class="venue-details">
                        <h4>{{ $booking->venue->name ?? 'Venue Name' }}</h4>
                        <p>{{ $booking->venue->location ?? 'Venue Location' }}</p>
                    </div>
                </div>

                <!-- Booking Details -->
                <div class="summary-details">
                    <div class="summary-item">
                        <span class="summary-label">Booking ID</span>
                        <span class="summary-value">#{{ $booking->id }}</span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Booking Date</span>
                        <span class="summary-value">
                            @if($booking->date)
                                {{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}
                            @elseif($booking->booking_date)
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                            @else
                                Not Set
                            @endif
                        </span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Duration</span>
                        <span class="summary-value">{{ $booking->duration ?? '1' }} day(s)</span>
                    </div>
                    
                    <div class="summary-item">
                        <span class="summary-label">Venue Price</span>
                        <span class="summary-value">Rp {{ number_format($booking->venue->price ?? 0, 0, ',', '.') }} /day</span>
                    </div>
                    
                    @if($booking->notes)
                    <div class="summary-item">
                        <span class="summary-label">Special Requests</span>
                        <span class="summary-value" style="text-align: right; max-width: 200px;">{{ $booking->notes }}</span>
                    </div>
                    @endif
                </div>

                <!-- Total Price -->
                <div class="total-price">
                    <span class="total-label">Total Amount</span>
                    <span class="total-amount">Rp {{ number_format($booking->total_price ?? $booking->venue->price ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Right Column: Payment Form -->
            <div class="payment-form-card">
                <h3 class="payment-form-title">Payment Method</h3>
                
                <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data" id="paymentForm">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="hidden" name="amount" value="{{ $booking->total_price ?? $booking->venue->price ?? 0 }}">

                    <!-- Payment Methods -->
                    <div class="form-group">
                        <label class="form-label">Select Payment Method *</label>
                        <div class="payment-methods">
                            <!-- Bank Transfer -->
                            <div class="payment-method-card">
                                <input type="radio" name="payment_method" id="transfer" value="bank_transfer" class="payment-method-input" checked>
                                <label for="transfer" class="payment-method-label">
                                    <i class="fas fa-university payment-method-icon"></i>
                                    <div class="payment-method-name">Bank Transfer</div>
                                    <div class="payment-method-desc">BCA, Mandiri, BNI</div>
                                </label>
                            </div>
                            
                            <!-- E-Wallet -->
                            <div class="payment-method-card">
                                <input type="radio" name="payment_method" id="ewallet" value="ewallet" class="payment-method-input">
                                <label for="ewallet" class="payment-method-label">
                                    <i class="fas fa-wallet payment-method-icon"></i>
                                    <div class="payment-method-name">E-Wallet</div>
                                    <div class="payment-method-desc">Gopay, OVO, Dana</div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Details (shown only when bank transfer is selected) -->
                    <div class="bank-details" id="bankDetails">
                        <div class="bank-title">Transfer to Our Bank Account:</div>
                        
                        <div class="bank-info">
                            <div class="bank-item">
                                <span class="bank-label">Bank Name</span>
                                <span class="bank-value">BCA (Bank Central Asia)</span>
                            </div>
                            
                            <div class="bank-item">
                                <span class="bank-label">Account Number</span>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="bank-value">1234 5678 9012</span>
                                    <button type="button" class="copy-btn" onclick="copyToClipboard('123456789012')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            
                            <div class="bank-item">
                                <span class="bank-label">Account Name</span>
                                <span class="bank-value">PT. IvoryAisle Indonesia</span>
                            </div>
                            
                            <div class="bank-item">
                                <span class="bank-label">Amount to Transfer</span>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="bank-value">Rp {{ number_format($booking->total_price ?? $booking->venue->price ?? 0, 0, ',', '.') }}</span>
                                    <button type="button" class="copy-btn" onclick="copyToClipboard('{{ $booking->total_price ?? $booking->venue->price ?? 0 }}')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- E-Wallet Details (shown only when e-wallet is selected) -->
                    <div class="bank-details hidden" id="ewalletDetails">
                        <div class="bank-title">E-Wallet Payment Details:</div>
                        
                        <div class="bank-info">
                            <div class="bank-item">
                                <span class="bank-label">Gopay</span>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="bank-value">0812-3456-7890</span>
                                    <button type="button" class="copy-btn" onclick="copyToClipboard('081234567890')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            
                            <div class="bank-item">
                                <span class="bank-label">OVO</span>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="bank-value">0812-3456-7890</span>
                                    <button type="button" class="copy-btn" onclick="copyToClipboard('081234567890')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            
                            <div class="bank-item">
                                <span class="bank-label">DANA</span>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="bank-value">0812-3456-7890</span>
                                    <button type="button" class="copy-btn" onclick="copyToClipboard('081234567890')">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Payment Proof -->
                    <div class="form-group">
                        <label class="form-label">Upload Payment Proof *</label>
                        
                        <div class="upload-section" id="dropArea">
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <div class="upload-text">
                                <h5>Upload your payment receipt</h5>
                                <p>Click to upload or drag and drop</p>
                                <p style="font-size: 12px; color: #ff4444; margin-top: 5px;">
                                    Format: JPG, PNG (Max 2MB)
                                </p>
                            </div>
                            <button type="button" class="upload-btn" onclick="document.getElementById('proof').click()">
                                <i class="fas fa-upload"></i> Choose File
                            </button>
                            <!-- PERHATIAN: Nama field harus "proof" -->
                            <input type="file" name="proof" id="proof" class="d-none" 
                                   accept=".jpg,.jpeg,.png" onchange="handleFileSelect(event)" required>
                            <div id="fileName"></div>
                        </div>

                        <!-- Image Preview -->
                        <div class="preview-container hidden" id="previewContainer">
                            <h5>Preview:</h5>
                            <img id="previewImage" class="preview-image" src="" alt="Payment Proof Preview">
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="terms-checkbox">
                        <label class="terms-label">
                            <input type="checkbox" name="terms" id="terms" required>
                            <span>I confirm that I have made the payment and the information provided is accurate. I understand that my booking will be confirmed once payment is verified by the admin.</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-payment" onclick="submitPayment(event)">
                        <i class="fas fa-paper-plane"></i>
                        <span>Submit Payment</span>
                    </button>

                    <p class="terms-notice">
                        By completing this payment, you agree to our Terms of Service and Privacy Policy.
                        Your booking will be confirmed within 1-2 business days after payment verification.
                    </p>
                </form>
            </div>
        </div>
    @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
    // Toggle payment details based on selected method
    document.querySelectorAll('.payment-method-input').forEach(input => {
        input.addEventListener('change', function() {
            const bankDetails = document.getElementById('bankDetails');
            const ewalletDetails = document.getElementById('ewalletDetails');
            
            if (this.value === 'bank_transfer') {
                bankDetails.classList.remove('hidden');
                ewalletDetails.classList.add('hidden');
            } else if (this.value === 'ewallet') {
                bankDetails.classList.add('hidden');
                ewalletDetails.classList.remove('hidden');
            }
        });
    });

    // Initialize with bank transfer selected
    document.addEventListener('DOMContentLoaded', function() {
        const bankTransferRadio = document.getElementById('transfer');
        if (bankTransferRadio) {
            bankTransferRadio.checked = true;
            const bankDetails = document.getElementById('bankDetails');
            if (bankDetails) {
                bankDetails.classList.remove('hidden');
            }
        }
    });

    // File upload handling
    const dropArea = document.getElementById('dropArea');
    const fileInput = document.getElementById('proof');
    const fileName = document.getElementById('fileName');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewImage');

    // Prevent default drag behaviors
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        if (dropArea) {
            dropArea.addEventListener(eventName, preventDefaults, false);
        }
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Highlight drop area when item is dragged over it
    ['dragenter', 'dragover'].forEach(eventName => {
        if (dropArea) {
            dropArea.addEventListener(eventName, highlight, false);
        }
    });

    ['dragleave', 'drop'].forEach(eventName => {
        if (dropArea) {
            dropArea.addEventListener(eventName, unhighlight, false);
        }
    });

    function highlight() {
        if (dropArea) {
            dropArea.classList.add('dragover');
        }
    }

    function unhighlight() {
        if (dropArea) {
            dropArea.classList.remove('dragover');
        }
    }

    // Handle dropped files
    if (dropArea) {
        dropArea.addEventListener('drop', handleDrop, false);
    }

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    }

    // Handle file selection
    function handleFileSelect(event) {
        handleFiles(event.target.files);
    }

    function handleFiles(files) {
        if (files.length > 0) {
            const file = files[0];
            
            // Validate file size (2MB max)
            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('File size must be less than 2MB');
                return;
            }
            
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                alert('Please upload JPG or PNG files only');
                return;
            }
            
            // Display file name
            if (fileName) {
                fileName.textContent = `Selected: ${file.name}`;
                fileName.style.color = 'var(--dark-gray)';
            }
            
            // Show preview for images
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImage && previewContainer) {
                        previewImage.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        }
    }

    // Copy to clipboard function
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Show success message
            const originalText = event.target.innerHTML;
            event.target.innerHTML = '<i class="fas fa-check"></i> Copied!';
            event.target.style.background = '#4CAF50';
            
            setTimeout(() => {
                event.target.innerHTML = originalText;
                event.target.style.background = '';
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy: ', err);
            alert('Failed to copy to clipboard');
        });
    }

    // Form submission
    function submitPayment(event) {
        event.preventDefault();
        
        const form = document.getElementById('paymentForm');
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
        const fileInput = document.getElementById('proof');
        const termsCheckbox = document.getElementById('terms');
        
        // Validation
        if (!paymentMethod) {
            alert('Please select a payment method');
            return false;
        }
        
        if (fileInput.files.length === 0) {
            alert('Please upload payment proof');
            return false;
        }
        
        if (!termsCheckbox.checked) {
            alert('Please agree to the terms and conditions');
            return false;
        }
        
        // Validate file
        const file = fileInput.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            alert('File size must be less than 2MB');
            return false;
        }
        
        // Show loading state
        const submitBtn = form.querySelector('.btn-submit-payment');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.disabled = true;
        
        // Submit form
        form.submit();
        
        // In case submission fails, revert button after 5 seconds
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    }

    // Make dropArea clickable
    if (dropArea) {
        dropArea.addEventListener('click', () => {
            if (fileInput) {
                fileInput.click();
            }
        });
    }
</script>
@endsection