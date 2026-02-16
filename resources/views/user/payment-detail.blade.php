@extends('layouts.app')

@section('title', 'Detail Pembayaran')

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
            --success-green: #28a745;
            --warning-yellow: #ffc107;
            --danger-red: #dc3545;
        }

        .payment-detail-container {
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

        .payment-detail-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
        }

        /* Invoice Card Styles */
        .invoice-card {
            background: var(--primary-white);
            border: 1px solid var(--border-gray);
            padding: 40px;
            transition: all 0.3s ease;
        }

        .invoice-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border-gray);
        }

        .invoice-title h3 {
            font-family: var(--playfair);
            font-size: 1.75rem;
            font-weight: 400;
            color: var(--primary-black);
            margin-bottom: 5px;
        }

        .invoice-title p {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            color: var(--text-gray);
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-family: var(--montserrat);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.1);
            color: var(--warning-yellow);
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-paid {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success-green);
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .status-verified {
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            border: 1px solid rgba(13, 110, 253, 0.3);
        }

        .status-rejected {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger-red);
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        /* Invoice Details */
        .invoice-details {
            margin-bottom: 40px;
        }

        .detail-group {
            margin-bottom: 25px;
        }

        .detail-label {
            font-family: var(--montserrat);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-gray);
            margin-bottom: 8px;
            display: block;
        }

        .detail-value {
            font-family: var(--montserrat);
            font-size: 1rem;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .detail-value-large {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .detail-value-primary {
            font-family: var(--playfair);
            font-size: 1.5rem;
            color: var(--primary-black);
        }

        /* Divider */
        .divider {
            height: 1px;
            background: var(--border-gray);
            margin: 30px 0;
        }

        /* Payment Method Info */
        .payment-method-info {
            background: var(--soft-gray);
            padding: 25px;
            border-radius: 8px;
            border: 1px solid var(--border-gray);
        }

        .method-title {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .method-title i {
            font-size: 1.25rem;
        }

        .method-details {
            display: grid;
            gap: 12px;
        }

        .method-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-gray);
        }

        .method-item:last-child {
            border-bottom: none;
        }

        .method-label {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            color: var(--text-gray);
        }

        .method-value {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--primary-black);
        }

        /* Proof Card Styles */
        .proof-card {
            background: var(--primary-white);
            border: 1px solid var(--border-gray);
            padding: 40px;
            transition: all 0.3s ease;
        }

        .proof-card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-family: var(--playfair);
            font-size: 1.5rem;
            font-weight: 400;
            color: var(--primary-black);
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-gray);
        }

        /* Upload Section */
        .upload-section {
            background: var(--soft-gray);
            border: 2px dashed var(--border-gray);
            border-radius: 8px;
            padding: 40px;
            text-align: center;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .upload-section:hover {
            border-color: var(--primary-black);
            background: var(--primary-white);
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--text-gray);
            margin-bottom: 20px;
        }

        .upload-text h5 {
            font-family: var(--montserrat);
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 10px;
        }

        .upload-text p {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            color: var(--text-gray);
            margin-bottom: 20px;
            line-height: 1.5;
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
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .upload-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* Image Preview */
        .image-preview-container {
            text-align: center;
            margin-top: 30px;
        }

        .preview-title {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--dark-gray);
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .preview-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .preview-image:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .preview-info {
            font-family: var(--montserrat);
            font-size: 0.75rem;
            color: var(--text-gray);
            margin-top: 10px;
        }

        /* Action Buttons */
        .action-buttons {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 50px;
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 2px solid transparent;
        }

        .btn-back {
            background: transparent;
            color: var(--text-gray);
            border-color: var(--border-gray);
        }

        .btn-back:hover {
            background: var(--soft-gray);
            color: var(--dark-gray);
            transform: translateY(-2px);
        }

        .btn-download {
            background: var(--success-green);
            color: var(--primary-white);
        }

        .btn-download:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-print {
            background: var(--primary-white);
            color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .btn-print:hover {
            background: var(--primary-black);
            color: var(--primary-white);
            transform: translateY(-2px);
        }

        /* No Proof Section */
        .no-proof {
            text-align: center;
            padding: 40px 20px;
        }

        .no-proof-icon {
            font-size: 4rem;
            color: var(--border-gray);
            margin-bottom: 20px;
        }

        .no-proof h4 {
            font-family: var(--playfair);
            font-size: 1.5rem;
            color: var(--text-gray);
            margin-bottom: 15px;
        }

        .no-proof p {
            font-family: var(--montserrat);
            font-size: 0.875rem;
            color: var(--text-gray);
            max-width: 300px;
            margin: 0 auto 25px;
            line-height: 1.6;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
        }

        .modal-image {
            max-width: 100%;
            max-height: 80vh;
            border-radius: 8px;
        }

        .modal-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: var(--primary-white);
            color: var(--primary-black);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.25rem;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: var(--primary-black);
            color: var(--primary-white);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .payment-detail-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .invoice-header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }

            .status-badge {
                align-self: flex-start;
            }
        }

        @media (max-width: 768px) {
            .payment-detail-container {
                padding: 60px 15px;
            }

            .invoice-card,
            .proof-card {
                padding: 30px 20px;
            }

            .section-header {
                margin-bottom: 40px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .upload-section {
                padding: 30px 20px;
            }
        }

        @media (max-width: 576px) {
            .section-title {
                font-size: 2rem;
            }

            .invoice-title h3 {
                font-size: 1.5rem;
            }

            .detail-value-primary {
                font-size: 1.25rem;
            }
        }
    </style>

    <div class="payment-detail-container">
        <!-- Header Section -->
        <div class="section-header">
            <div class="section-label">
                <span class="label-line"></span>
                <span class="label-text">Payment Information</span>
                <span class="label-line"></span>
            </div>
            <h1 class="section-title">Payment Details</h1>
            <p style="font-family: var(--montserrat); color: var(--text-gray); max-width: 600px; margin: 0 auto;">
                View and manage your payment details. You can download the receipt or upload additional documents if needed.
            </p>
        </div>

        <div class="payment-detail-content">
            <!-- Left Column: Invoice Details -->
            <div class="invoice-card">
                <div class="invoice-header">
                    <div class="invoice-title">
                        <h3>Invoice {{ $payment->invoice_number }}</h3>
                        <p>Booking ID: #{{ str_pad($payment->booking_id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <span class="status-badge 
                        @if($payment->status == 'pending') status-pending
                        @elseif($payment->status == 'paid') status-paid
                        @elseif($payment->status == 'verified') status-verified
                        @else status-rejected @endif">
                        {{ strtoupper($payment->status) }}
                    </span>
                </div>

                <div class="invoice-details">
                    <!-- Payment Amount -->
                    <div class="detail-group">
                        <span class="detail-label">Amount Paid</span>
                        <p class="detail-value-primary">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                    </div>

                    <!-- Payment Date -->
                    <div class="detail-group">
                        <span class="detail-label">Payment Date</span>
                        <p class="detail-value-large">
                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y, H:i') }}</p>
                    </div>

                    <div class="divider"></div>

                    <!-- Payment Method -->
                    <div class="payment-method-info">
                        @php
                            $methodIcon = 'fas fa-question-circle';
                            $methodTitle = 'Unknown Method';

                            switch ($payment->payment_method) {
                                case 'bank_transfer':
                                    $methodIcon = 'fas fa-university';
                                    $methodTitle = 'Bank Transfer';
                                    break;
                                case 'qris':
                                    $methodIcon = 'fas fa-qrcode';
                                    $methodTitle = 'QRIS';
                                    break;
                                case 'ewallet':
                                    $methodIcon = 'fas fa-wallet';
                                    $methodTitle = 'E-Wallet';
                                    break;
                                case 'credit_card':
                                    $methodIcon = 'fas fa-credit-card';
                                    $methodTitle = 'Credit Card';
                                    break;
                            }
                        @endphp

                        <div class="method-title">
                            <i class="{{ $methodIcon }}"></i>
                            <span>{{ $methodTitle }}</span>
                        </div>

                        @if($payment->bank_name || $payment->account_name || $payment->account_number)
                            <div class="method-details">
                                @if($payment->bank_name)
                                    <div class="method-item">
                                        <span class="method-label">Bank Name</span>
                                        <span class="method-value">{{ $payment->bank_name }}</span>
                                    </div>
                                @endif

                                @if($payment->account_name)
                                    <div class="method-item">
                                        <span class="method-label">Account Name</span>
                                        <span class="method-value">{{ $payment->account_name }}</span>
                                    </div>
                                @endif

                                @if($payment->account_number)
                                    <div class="method-item">
                                        <span class="method-label">Account Number</span>
                                        <span class="method-value">{{ $payment->account_number }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Payment Proof -->
            <div class="proof-card">
                <h3 class="card-title">Payment Proof</h3>

                @if($payment->proof)
                    <!-- Image Preview -->
                    <div class="image-preview-container">
                        <div class="preview-title">Uploaded Receipt</div>
                        <img src="{{ asset('storage/' . $payment->proof) }}" alt="Payment Proof" class="preview-image"
                            onclick="openModal(this.src)">
                        <div class="preview-info">
                            Uploaded on {{ \Carbon\Carbon::parse($payment->updated_at)->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <a href="{{ route('home') }}" class="btn btn-back">
                            <i class="fas fa-arrow-left"></i>
                            Back
                        </a>

                        <div style="display: flex; gap: 10px;">
                            <a href="{{ asset('storage/' . $payment->proof) }}"
                                download="payment-proof-{{ $payment->invoice_number }}.jpg" class="btn btn-download">
                                <i class="fas fa-download"></i>
                                Download
                            </a>

                            <button onclick="window.print()" class="btn btn-print">
                                <i class="fas fa-print"></i>
                                Print
                            </button>
                        </div>
                    </div>
                @else
                    <!-- No Proof Uploaded -->
                    <div class="no-proof">
                        <div class="no-proof-icon">
                            <i class="fas fa-file-image"></i>
                        </div>
                        <h4>No Proof Uploaded</h4>
                        <p>You haven't uploaded any payment proof yet.</p>

                        <!-- Upload Form -->
                        <div class="upload-section" onclick="document.getElementById('uploadInput').click()">
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <div class="upload-text">
                                <h5>Upload Payment Proof</h5>
                                <p>Click to upload your payment receipt</p>
                                <p style="font-size: 12px; color: #ff4444; margin-top: 5px;">
                                    Format: JPG, PNG (Max 2MB)
                                </p>
                            </div>
                            <button class="upload-btn">
                                <i class="fas fa-upload"></i> Choose File
                            </button>
                            <input type="file" id="uploadInput" class="d-none" accept=".jpg,.jpeg,.png"
                                onchange="handleFileUpload(event)">
                            <div id="fileName" style="margin-top: 15px;"></div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <a href="{{ url()->previous() ?: route('bookings.index') }}" class="btn btn-back">
                                <i class="fas fa-arrow-left"></i>
                                Back
                            </a>

                            <button onclick="window.print()" class="btn btn-print">
                                <i class="fas fa-print"></i>
                                Print Invoice
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal-overlay" id="imageModal" onclick="closeModal()">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="modal-close" onclick="closeModal()">&times;</span>
            <img id="modalImage" class="modal-image" src="" alt="Payment Proof">
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // Modal Functions
        function openModal(imageSrc) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageSrc;
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // File Upload Handling
        function handleFileUpload(event) {
            const file = event.target.files[0];
            const fileName = document.getElementById('fileName');

            if (file) {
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
                    fileName.style.fontWeight = '500';
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    // Here you would typically upload the file via AJAX
                    // For now, we'll just show a success message
                    alert('File selected: ' + file.name + '\n\nIn a real application, this would upload to the server.');
                };
                reader.readAsDataURL(file);
            }
        }

        // Print Function
        window.addEventListener('beforeprint', function () {
            // You can customize what gets printed
            const printTitle = document.createElement('h1');
            printTitle.innerHTML = 'Invoice {{ $payment->invoice_number }}';
            printTitle.style.textAlign = 'center';
            printTitle.style.marginBottom = '30px';
            printTitle.style.fontFamily = 'var(--playfair)';

            document.body.insertBefore(printTitle, document.body.firstChild);
        });

        window.addEventListener('afterprint', function () {
            // Clean up after printing
            const printTitle = document.querySelector('h1');
            if (printTitle && printTitle.innerHTML === 'Invoice {{ $payment->invoice_number }}') {
                printTitle.remove();
            }
        });
    </script>
@endsection