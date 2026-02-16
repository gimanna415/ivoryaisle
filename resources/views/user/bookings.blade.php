@extends('layouts.app')

@section('title', 'My Bookings')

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

        .bookings-container {
            min-height: 80vh;
            background: var(--primary-white);
            padding: 80px 20px;
        }

        .section-header {
            max-width: 1400px;
            margin: 0 auto 40px;
        }

        .section-label {
            display: flex;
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
            margin-bottom: 16px;
            letter-spacing: -1px;
        }

        .section-description {
            font-family: var(--montserrat);
            font-size: 1.063rem;
            font-weight: 300;
            line-height: 1.7;
            color: var(--text-gray);
            max-width: 600px;
        }

        .bookings-table-container {
            max-width: 1400px;
            margin: 0 auto;
            background: var(--primary-white);
            border: 1px solid var(--border-gray);
            overflow: hidden;
        }

        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            font-family: var(--montserrat);
        }

        .bookings-table thead {
            background: var(--primary-black);
        }

        .bookings-table th {
            padding: 24px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--primary-white);
            border-bottom: 1px solid var(--border-gray);
        }

        .bookings-table tbody tr {
            border-bottom: 1px solid var(--border-gray);
            transition: all 0.3s ease;
        }

        .bookings-table tbody tr:hover {
            background: var(--soft-gray);
        }

        .bookings-table td {
            padding: 24px 20px;
            font-size: 0.938rem;
            color: var(--dark-gray);
            vertical-align: middle;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            font-size: 0.813rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 50px;
            border: 2px solid transparent;
        }

        .status-pending {
            background: var(--soft-gray);
            color: var(--dark-gray);
            border-color: var(--medium-gray);
        }

        .status-paid {
            background: var(--primary-white);
            color: var(--primary-black);
            border-color: var(--primary-black);
        }

        .status-approved {
            background: var(--primary-black);
            color: var(--primary-white);
        }

        .status-cancelled {
            background: var(--primary-white);
            color: var(--text-gray);
            border-color: var(--text-gray);
        }

        .action-form {
            display: inline-block;
        }

        .btn-cancel {
            padding: 10px 24px;
            background: var(--primary-white);
            color: var(--primary-black);
            border: 2px solid var(--primary-black);
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 50px;
        }

        .btn-cancel:hover {
            background: var(--primary-black);
            color: var(--primary-white);
            transform: translateY(-2px);
        }

        .btn-disabled {
            padding: 10px 24px;
            background: var(--soft-gray);
            color: var(--text-gray);
            border: 2px solid var(--border-gray);
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 50px;
            cursor: not-allowed;
        }

        .price-cell {
            font-weight: 600;
            color: var(--primary-black);
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: var(--soft-gray);
            border: 1px solid var(--border-gray);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--text-gray);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-family: var(--playfair);
            font-size: 1.5rem;
            font-weight: 300;
            color: var(--dark-gray);
            margin-bottom: 12px;
        }

        .empty-state p {
            font-family: var(--montserrat);
            color: var(--text-gray);
            max-width: 400px;
            margin: 0 auto 24px;
        }

        .btn-explore {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 32px;
            background: var(--primary-black);
            color: var(--primary-white);
            border: 2px solid var(--primary-black);
            font-family: var(--montserrat);
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 50px;
        }

        .btn-explore:hover {
            background: transparent;
            color: var(--primary-black);
            transform: translateY(-2px);
        }

        @media (max-width: 1024px) {
            .bookings-table {
                display: block;
                overflow-x: auto;
            }

            .bookings-table th,
            .bookings-table td {
                min-width: 150px;
                white-space: nowrap;
            }
        }

        @media (max-width: 768px) {
            .bookings-container {
                padding: 60px 20px;
            }

            .bookings-table th,
            .bookings-table td {
                padding: 16px 12px;
                font-size: 0.875rem;
            }

            .status-badge {
                padding: 6px 12px;
                font-size: 0.75rem;
            }

            .btn-cancel,
            .btn-disabled {
                padding: 8px 16px;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 576px) {
            .section-header {
                text-align: center;
            }

            .section-label {
                justify-content: center;
            }

            .bookings-table-container {
                border: none;
            }

            .bookings-table thead {
                display: none;
            }

            .bookings-table tbody tr {
                display: block;
                margin-bottom: 24px;
                border: 1px solid var(--border-gray);
                padding: 20px;
            }

            .bookings-table td {
                display: block;
                padding: 12px 0;
                border: none;
            }

            .bookings-table td::before {
                content: attr(data-label);
                font-weight: 600;
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: var(--text-gray);
                display: block;
                margin-bottom: 4px;
            }

            .bookings-table td:last-child {
                border-top: 1px solid var(--border-gray);
                margin-top: 12px;
                padding-top: 20px;
            }
        }
    </style>

    <div class="bookings-container">
        <div class="section-header">
            <div class="section-label">
                <span class="label-line"></span>
                <span class="label-text">Your Journey</span>
                <span class="label-line"></span>
            </div>
            <h2 class="section-title">Your Bookings</h2>
            <p class="section-description">Manage all your venue reservations in one place. Track statuses, view details,
                and make changes as needed.</p>
        </div>

        @if($bookings->count())
            <div class="bookings-table-container">
                <table class="bookings-table">
                    <thead>
                        <tr>
                            <th>Venue</th>
                            <th>Booking Date</th>
                            <th>Duration</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $b)
                            <tr>
                                <td data-label="Venue">{{ $b->venue->name }}</td>
                                <td data-label="Booking Date">{{ $b->booking_date->format('d M Y') }}</td>
                                <td data-label="Duration">{{ $b->duration }} days</td>
                                <td data-label="Total Price" class="price-cell">Rp {{ number_format($b->total_price, 0, ',', '.') }}
                                </td>
                                <td data-label="Status">
                                    <span class="status-badge 
                                            @if($b->status === 'pending') status-pending
                                            @elseif($b->status === 'paid') status-paid
                                            @elseif($b->status === 'approved') status-approved
                                            @elseif($b->status === 'cancelled') status-cancelled
                                            @endif">
                                        {{ ucfirst($b->status) }}
                                    </span>
                                </td>
                                <td data-label="Notes">{{ $b->notes ?? '-' }}</td>
                                <td data-label="Action">
                                    @if($b->status === 'pending')
                                        <form action="{{ route('bookings.cancel', $b->id) }}" method="POST" class="action-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-cancel"
                                                onclick="return confirm('Are you sure you want to cancel this booking?')">
                                                Cancel
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn-disabled">No Action</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-calendar-alt"></i>
                <h3>No Bookings Yet</h3>
                <p>You haven't made any bookings yet. Start exploring our curated collection of venues to find your perfect
                    space.</p>
                <a href="{{ route('venues.index') }}" class="btn-explore">
                    <span>Explore Venues</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        @endif
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
@endsection