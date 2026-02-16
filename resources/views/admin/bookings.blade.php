@extends('layouts.admin')

@section('title', 'Manage Bookings')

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
            --paid: #3b82f6;
            --approved: #10b981;
            --cancelled: #ef4444;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            padding: 1rem 0;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-black);
            background-color: var(--pure-white);
            border: 1px solid var(--border-color);
            padding: 0.5rem 0.75rem;
            transition: all 0.2s ease;
        }

        .pagination .page-item .page-link:hover {
            color: var(--pure-white);
            background-color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .pagination .page-item.active .page-link {
            color: var(--pure-white);
            background-color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .pagination .page-item.disabled .page-link {
            color: var(--medium-gray);
            background-color: var(--off-white);
            border-color: var(--border-color);
        }

        .pagination-info {
            font-family: 'Montserrat', sans-serif;
            color: var(--medium-gray);
            font-size: 0.9rem;
            text-align: center;
            margin-top: 0.5rem;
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
        .btn-filter,
        .btn-update,
        .badge,
        .form-label,
        .table th,
        .dropdown-toggle,
        .booking-detail-title {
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

        .btn-warning {
            background-color: var(--primary-black);
            border-color: var(--primary-black);
            color: var(--pure-white);
        }

        .btn-warning:hover {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: var(--pure-white);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-secondary {
            border-color: var(--medium-gray);
            color: var(--medium-gray);
        }

        .btn-outline-secondary:hover {
            background-color: var(--medium-gray);
            border-color: var(--medium-gray);
            color: var(--pure-white);
        }

        .btn-outline-primary,
        .btn-outline-warning,
        .btn-outline-danger {
            border-width: 1px;
        }

        .btn-outline-primary:hover,
        .btn-outline-warning:hover,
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

        .badge-paid {
            background-color: var(--paid) !important;
            color: white;
        }

        .badge-approved {
            background-color: var(--approved) !important;
            color: white;
        }

        .badge-cancelled {
            background-color: var(--cancelled) !important;
            color: white;
        }

        .badge-secondary {
            background-color: var(--medium-gray) !important;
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

        .btn-update {
            background-color: var(--pure-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-black);
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .btn-update:hover {
            background-color: var(--primary-black);
            color: var(--pure-white);
            border: 2px solid var(--primary-black);
        }

        .booking-detail-title {
            font-family: 'Playfair Display', serif;
            color: var(--primary-black);
            border-bottom: 1px solid var(--light-gray);
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }

        .booking-detail-text {
            font-family: 'Montserrat', sans-serif;
            color: var(--secondary-black);
            line-height: 1.6;
        }

        .booking-detail-text strong {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--primary-black);
        }

        .customer-info,
        .venue-info,
        .booking-info,
        .payment-info {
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

        .payment-proof-container {
            margin-top: 0.5rem;
            padding: 0.75rem;
            background-color: var(--off-white);
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        .status-update-form {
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
        }

        .action-buttons {
            display: flex;
            gap: 0.25rem;
        }

        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            h2 {
                font-size: 1.5rem;
            }

            .card-header h5 {
                font-size: 1.1rem;
            }

            .btn-filter,
            .btn-update {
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

            .table-responsive {
                border: none;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.125rem;
            }

            .action-buttons .btn {
                width: 100%;
                padding: 0.2rem 0.4rem;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 576px) {
            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 1rem;
            }

            h2 {
                margin-bottom: 0.5rem;
            }

            .dropdown {
                width: 100%;
            }

            .btn-filter {
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Manage Bookings</h2>
        <div class="dropdown">
            <button class="btn btn-filter dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-funnel me-2"></i>Filter by Status
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}">All Bookings</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}?status=pending">Pending</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}?status=paid">Paid</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}?status=approved">Approved</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.bookings.index') }}?status=cancelled">Cancelled</a></li>
            </ul>
        </div>
    </div>

    @if(isset($formType) && $formType == 'show' && isset($booking))
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Booking Details #{{ $booking->id }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="customer-info">
                            <h6 class="booking-detail-title">Customer Information</h6>
                            <div class="booking-detail-text">
                                <p><strong>Name:</strong> {{ $booking->user->name }}</p>
                                <p><strong>Email:</strong> {{ $booking->user->email }}</p>
                                <p><strong>Phone:</strong> {{ $booking->user->phone ?? '-' }}</p>
                                <p><strong>Registered:</strong> {{ $booking->user->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="venue-info">
                            <h6 class="booking-detail-title">Venue Information</h6>
                            <div class="booking-detail-text">
                                <p><strong>Venue:</strong> {{ $booking->venue->name }}</p>
                                <p><strong>Location:</strong> {{ $booking->venue->location }}</p>
                                <p><strong>Capacity:</strong> {{ $booking->venue->capacity }} people</p>
                                <p><strong>Price:</strong> Rp {{ number_format($booking->venue->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="booking-info">
                            <h6 class="booking-detail-title">Booking Details</h6>
                            <div class="booking-detail-text">
                                <p><strong>Booking Date:</strong> {{ $booking->booking_date->format('d F Y') }}</p>
                                <p><strong>Total Price:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                <p><strong>Status:</strong>
                                    @if($booking->status == 'pending')
                                        <span class="badge badge-pending">Pending</span>
                                    @elseif($booking->status == 'paid')
                                        <span class="badge badge-paid">Paid</span>
                                    @elseif($booking->status == 'approved')
                                        <span class="badge badge-approved">Approved</span>
                                    @else
                                        <span class="badge badge-cancelled">Cancelled</span>
                                    @endif
                                </p>
                                <p><strong>Booked On:</strong> {{ $booking->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($booking->payment)
                        <div class="col-md-6">
                            <div class="payment-info">
                                <h6 class="booking-detail-title">Payment Information</h6>
                                <div class="booking-detail-text">
                                    <p><strong>Payment ID:</strong> #{{ $booking->payment->id }}</p>
                                    <p><strong>Method:</strong> {{ ucfirst($booking->payment->payment_method) }}</p>
                                    <p><strong>Amount:</strong> Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</p>
                                    <p><strong>Status:</strong>
                                        @if($booking->payment->status == 'pending')
                                            <span class="badge badge-pending">Pending</span>
                                        @elseif($booking->payment->status == 'verified')
                                            <span class="badge badge-approved">Verified</span>
                                        @else
                                            <span class="badge badge-cancelled">Rejected</span>
                                        @endif
                                    </p>
                                    @if($booking->payment->proof)
                                        <div class="payment-proof-container">
                                            <p><strong>Proof of Payment:</strong></p>
                                            <img src="{{ asset('storage/' . $booking->payment->proof) }}" alt="Payment Proof"
                                                class="img-thumbnail" style="max-height: 150px;">
                                            <p class="text-muted mt-2 mb-0">
                                                <small>Uploaded: {{ $booking->payment->created_at->format('d M Y H:i') }}</small>
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <hr>

                <div class="mt-4 status-update-form">
                    <h6 class="booking-detail-title mb-3">Update Booking Status</h6>
                    <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-8">
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-update w-100">
                                <i class="bi bi-save me-2"></i>Update Status
                            </button>
                        </div>
                    </form>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to List
                    </a>

                    @if(!$booking->payment && $booking->status != 'cancelled')
                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this booking?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger ms-2">
                                <i class="bi bi-trash me-2"></i>Delete Booking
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
                                <th>Venue</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td>#{{ $booking->id }}</td>
                                    <td>
                                        <strong>{{ $booking->user->name }}</strong><br>
                                        <small class="text-muted">{{ $booking->user->email }}</small>
                                    </td>
                                    <td>{{ $booking->venue->name }}</td>
                                    <td>{{ $booking->booking_date->format('d/m/y') }}</td>
                                    <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($booking->status == 'pending')
                                            <span class="badge badge-pending">Pending</span>
                                        @elseif($booking->status == 'paid')
                                            <span class="badge badge-paid">Paid</span>
                                        @elseif($booking->status == 'approved')
                                            <span class="badge badge-approved">Approved</span>
                                        @else
                                            <span class="badge badge-cancelled">Cancelled</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($booking->payment)
                                            @if($booking->payment->status == 'pending')
                                                <span class="badge badge-pending">Pending</span>
                                            @elseif($booking->payment->status == 'verified')
                                                <span class="badge badge-approved">Verified</span>
                                            @else
                                                <span class="badge badge-cancelled">Rejected</span>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary">No Payment</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                                class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if(!$booking->payment && $booking->status != 'cancelled')
                                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST"
                                                    onsubmit="return confirm('Delete this booking?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty-state">
                                        <i class="bi bi-calendar-x fs-1 mb-3"></i>
                                        <h5>No Bookings Found</h5>
                                        <p class="text-muted">No booking records available</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($bookings->hasPages())
                    <div class="card-footer">
                        <div class="pagination-wrapper">
                            {{ $bookings->links('vendor.pagination.bootstrap-5') }}
                        </div>

                        <div class="pagination-info">
                            Showing {{ $bookings->firstItem() }} to {{ $bookings->lastItem() }} of {{ $bookings->total() }} results
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        @if(session('status_updated'))
            setTimeout(function () {
                window.location.reload();
            }, 2000);
        @endif

        document.addEventListener('DOMContentLoaded', function () {
            const currencyElements = document.querySelectorAll('.currency-format');
            currencyElements.forEach(element => {
                const value = parseInt(element.textContent.replace(/[^\d]/g, ''));
                if (!isNaN(value)) {
                    element.textContent = 'Rp ' + value.toLocaleString('id-ID');
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            const deleteForms = document.querySelectorAll('form[onsubmit*="confirm"]');

            deleteForms.forEach(form => {
                const originalSubmit = form.onsubmit;
                form.onsubmit = null;

                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const message = this.getAttribute('onsubmit').match(/confirm\('([^']+)'\)/)[1];

                    if (confirm(message)) {
                        this.submit();
                    }
                });
            });
        });
    </script>
@endpush