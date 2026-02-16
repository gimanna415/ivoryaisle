@extends('layouts.admin')

@section('title', 'Manage Payments')

@push('styles')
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
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .card-header h5,
        .btn-verify,
        .badge,
        .form-label,
        .table th,
        .pagination .page-link,
        .dropdown-toggle,
        .payment-detail-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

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
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
            color: var(--secondary-black);
            font-family: 'Montserrat', sans-serif;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.03);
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

        .btn-primary:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: var(--pure-white);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-secondary {
            border-color: var(--medium-gray);
            color: var(--medium-gray);
            font-family: 'Montserrat', sans-serif;
        }

        .btn-outline-secondary:hover {
            background-color: var(--medium-gray);
            border-color: var(--medium-gray);
            color: var(--pure-white);
        }

        .btn-outline-primary,
        .btn-outline-danger {
            border-width: 1px;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-outline-primary:hover,
        .btn-outline-danger:hover {
            transform: translateY(-1px);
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

        .badge-booking-pending {
            background-color: var(--pending) !important;
            color: white;
        }

        .badge-booking-paid {
            background-color: var(--verified) !important;
            color: white;
        }

        .badge-booking-approved {
            background-color: #10b981 !important;
            color: white;
        }

        .badge-booking-cancelled {
            background-color: var(--rejected) !important;
            color: white;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 0.5rem 0.75rem;
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-black);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-black);
            box-shadow: 0 0 0 0.25rem rgba(26, 26, 26, 0.1);
        }

        .form-label {
            font-weight: 500;
            color: var(--primary-black);
            margin-bottom: 0.5rem;
        }

        h2 {
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .img-thumbnail,
        .img-fluid {
            border: 1px solid var(--border-color);
            border-radius: 4px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            color: var(--primary-black);
            border-color: var(--border-color);
            font-family: 'Montserrat', sans-serif;
        }

        .page-link:hover {
            color: var(--pure-white);
            background-color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .page-item.active .page-link {
            background-color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .btn-group .btn {
            border-radius: 4px;
            margin-right: 0.25rem;
        }

        .btn-filter {
            background-color: var(--pure-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-black);
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .btn-filter:hover {
            background-color: var(--primary-black);
            color: var(--pure-white);
            border: 2px solid var(--primary-black);
        }

        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            color: var(--primary-black);
            padding: 0.5rem 1rem;
            transition: all 0.2s ease;
            font-family: 'Montserrat', sans-serif;
        }

        .dropdown-item:hover {
            background-color: var(--off-white);
            color: var(--primary-black);
        }

        hr {
            border-color: var(--light-gray);
            opacity: 0.5;
        }

        .btn-verify {
            background-color: var(--pure-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-black);
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .btn-verify:hover {
            background-color: var(--primary-black);
            color: var(--pure-white);
            border: 2px solid var(--primary-black);
        }

        .payment-detail-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary-black);
            border-bottom: 1px solid var(--light-gray);
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .payment-detail-text {
            font-family: 'Montserrat', sans-serif;
            color: var(--secondary-black);
            line-height: 1.6;
        }

        .payment-detail-text strong {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--primary-black);
        }

        .payment-info,
        .proof-info,
        .booking-info,
        .customer-info {
            background-color: var(--off-white);
            border-radius: 6px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--light-gray);
        }

        .table tbody td strong {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .text-muted {
            color: var(--medium-gray) !important;
            font-family: 'Montserrat', sans-serif;
        }

        @media (max-width: 768px) {
            h2 {
                font-size: 1.5rem;
            }

            .card-header h5 {
                font-size: 1.1rem;
            }

            .btn-filter,
            .btn-verify {
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }

            .table thead th {
                padding: 0.75rem;
                font-size: 0.8rem;
            }

            .table tbody td {
                padding: 0.75rem;
            }
        }

        .proof-image-container {
            margin-top: 0.5rem;
            padding: 0.75rem;
            background-color: var(--off-white);
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        .proof-image-container img {
            max-height: 300px;
            object-fit: contain;
        }

        .verification-form {
            background-color: var(--off-white);
            border-radius: 6px;
            padding: 1.5rem;
            border: 1px solid var(--light-gray);
        }

        .form-select {
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
        }

        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
        }

        .empty-state i {
            color: var(--light-gray);
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .empty-state h5 {
            color: var(--primary-black);
            margin-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }

        .action-buttons {
            display: flex;
            gap: 0.25rem;
        }

        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .booking-link {
            color: var(--primary-black);
            text-decoration: none;
            font-weight: 500;
            font-family: 'Montserrat', sans-serif;
        }

        .booking-link:hover {
            color: var(--accent-color);
            text-decoration: underline;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-section {
            background-color: var(--off-white);
            border-radius: 6px;
            padding: 1.25rem;
            border: 1px solid var(--light-gray);
        }
    </style>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Manage Payments</h2>
        <div class="dropdown">
            <button class="btn btn-filter dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-filter me-2"></i>Filter by Status
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.payments.index') }}">All Payments</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="{{ route('admin.payments.index') }}?status=pending">Pending</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.payments.index') }}?status=verified">Verified</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.payments.index') }}?status=rejected">Rejected</a></li>
            </ul>
        </div>
    </div>

    @if(isset($formType) && $formType == 'show' && isset($payment))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Payment Details #{{ $payment->id }}</h5>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-section">
                        <h6 class="payment-detail-title">Payment Information</h6>
                        <div class="payment-detail-text">
                            <p><strong>Payment ID:</strong> #{{ $payment->id }}</p>
                            <p><strong>Amount:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <p><strong>Method:</strong> {{ ucfirst($payment->payment_method) }}</p>
                            <p><strong>Date:</strong> {{ $payment->payment_date }}</p>
                            <p><strong>Status:</strong>
                                @if($payment->status == 'pending')
                                    <span class="badge badge-pending">Pending</span>
                                @elseif($payment->status == 'verified')
                                    <span class="badge badge-verified">Verified</span>
                                @else
                                    <span class="badge badge-rejected">Rejected</span>
                                @endif
                            </p>
                            <p><strong>Submitted:</strong> {{ $payment->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="info-section">
                        <h6 class="payment-detail-title">Proof of Payment</h6>
                        <div class="proof-image-container">
                            @if($payment->proof)
                                <img src="{{ asset('storage/' . $payment->proof) }}" alt="Payment Proof"
                                    class="img-fluid rounded mb-3">
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $payment->proof) }}" target="_blank"
                                        class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-external-link-alt me-1"></i>Open Full Size
                                    </a>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No proof uploaded</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-section">
                        <h6 class="payment-detail-title">Booking Information</h6>
                        <div class="payment-detail-text">
                            <p><strong>Booking ID:</strong>
                                <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="booking-link">
                                    #{{ $payment->booking->id }}
                                </a>
                            </p>
                            <p><strong>Customer:</strong> {{ $payment->booking->user->name }}</p>
                            <p><strong>Venue:</strong> {{ $payment->booking->venue->name }}</p>
                            <p><strong>Booking Date:</strong> {{ $payment->booking->booking_date->format('d F Y') }}</p>
                            <p><strong>Booking Status:</strong>
                                @if($payment->booking->status == 'pending')
                                    <span class="badge badge-booking-pending">Pending</span>
                                @elseif($payment->booking->status == 'paid')
                                    <span class="badge badge-booking-paid">Paid</span>
                                @elseif($payment->booking->status == 'approved')
                                    <span class="badge badge-booking-approved">Approved</span>
                                @else
                                    <span class="badge badge-booking-cancelled">Cancelled</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="info-section">
                        <h6 class="payment-detail-title">Customer Information</h6>
                        <div class="payment-detail-text">
                            <p><strong>Name:</strong> {{ $payment->booking->user->name }}</p>
                            <p><strong>Email:</strong> {{ $payment->booking->user->email }}</p>
                            <p><strong>Phone:</strong> {{ $payment->booking->user->phone ?? '-' }}</p>
                            <p><strong>Registered:</strong> {{ $payment->booking->user->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="verification-form mt-4">
                    <h6 class="payment-detail-title mb-3">Payment Verification</h6>
                    <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <select name="status" class="form-select" required>
                                <option value="verified" {{ $payment->status == 'verified' ? 'selected' : '' }}>Verify Payment
                                </option>
                                <option value="rejected" {{ $payment->status == 'rejected' ? 'selected' : '' }}>Reject Payment
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-verify w-100">
                                <i class="fas fa-check-circle me-2"></i>Submit Verification
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>

                    @if($payment->status == 'pending')
                        <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this payment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger ms-2">
                                <i class="fas fa-trash me-2"></i>Delete Payment
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if(!isset($formType) || $formType == 'index')
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Booking ID</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td>#{{ $payment->id }}</td>
                                    <td>
                                        <strong>{{ $payment->booking->user->name }}</strong><br>
                                        <small class="text-muted">{{ $payment->booking->user->email }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="booking-link">
                                            #{{ $payment->booking_id }}
                                        </a>
                                    </td>
                                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td>{{ ucfirst($payment->payment_method) }}</td>
                                    <td>{{ $payment->payment_date ?? '-' }}</td>
                                    <td>
                                        @if($payment->status == 'pending')
                                            <span class="badge badge-pending">Pending</span>
                                        @elseif($payment->status == 'verified')
                                            <span class="badge badge-verified">Verified</span>
                                        @else
                                            <span class="badge badge-rejected">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.payments.show', $payment->id) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($payment->status == 'pending')
                                                <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST"
                                                    onsubmit="return confirm('Delete this payment?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="fas fa-credit-card fa-3x mb-3"></i>
                                        <h5>No Payments Found</h5>
                                        <p class="text-muted">No payment records available</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($payments->hasPages())
                    <div class="card-footer">
                        {{ $payments->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        @if(session('payment_verified'))
            setTimeout(function () {
                window.location.reload();
            }, 2000);
        @endif

        document.addEventListener('DOMContentLoaded', function () {
            const amountElements = document.querySelectorAll('.payment-amount');
            amountElements.forEach(element => {
                const value = parseInt(element.textContent.replace(/[^\d]/g, ''));
                if (!isNaN(value)) {
                    element.textContent = 'Rp ' + value.toLocaleString('id-ID');
                }
            });

            const verifyForm = document.querySelector('form[action*="verify"]');
            if (verifyForm) {
                verifyForm.addEventListener('submit', function (e) {
                    const statusSelect = this.querySelector('select[name="status"]');
                    const status = statusSelect.value;
                    const action = status === 'verified' ? 'verify' : 'reject';

                    if (!confirm(`Are you sure you want to ${action} this payment?`)) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush