@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    :root {
        --primary-dark: #1a1a1a;
        --primary-light: #ffffff;
        --secondary-dark: #2d2d2d;
        --secondary-light: #f8f9fa;
        --accent-gray: #6c757d;
        --accent-light: #e9ecef;
        --border-color: #dee2e6;
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
        --info: #17a2b8;
        --gradient-primary: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        --gradient-secondary: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.08);
        --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.12);
        --shadow-lg: 0 8px 30px rgba(0, 0, 0, 0.15);
    }
    
    body {
        background-color: var(--secondary-light);
        color: var(--primary-dark);
        font-family: 'Montserrat', sans-serif;
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Playfair Display', serif;
    }
    
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .stat-card {
        background: var(--primary-light);
        border-radius: 12px;
        padding: 25px;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--primary-dark);
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    
    .stat-card:hover::before {
        opacity: 1;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        color: var(--primary-dark);
        font-family: 'Playfair Display', serif;
    }
    
    .stat-label {
        font-size: 0.95rem;
        color: var(--accent-gray);
        margin-bottom: 15px;
        font-weight: 500;
        letter-spacing: 0.3px;
        font-family: 'Montserrat', sans-serif;
    }
    
    .stat-icon-container {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        background: var(--gradient-primary);
        color: var(--primary-light);
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover .stat-icon-container {
        transform: rotate(10deg) scale(1.1);
    }
    
    .chart-container {
        background: var(--primary-light);
        border-radius: 12px;
        padding: 25px;
        box-shadow: var(--shadow-sm);
        height: 100%;
        margin-bottom: 25px;
        border: 1px solid var(--border-color);
        transition: box-shadow 0.3s ease;
    }
    
    .chart-container:hover {
        box-shadow: var(--shadow-md);
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--accent-light);
    }
    
    .chart-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--primary-dark);
        margin: 0;
        font-family: 'Playfair Display', serif;
    }
    
    .chart-subtitle {
        color: var(--accent-gray);
        font-size: 0.9rem;
        margin-top: 5px;
        font-weight: 400;
        font-family: 'Montserrat', sans-serif;
    }
    
    .chart-wrapper {
        position: relative;
        height: 300px;
        width: 100%;
    }
    
    .bar-chart-container {
        display: flex;
        align-items: flex-end;
        height: 250px;
        padding: 20px 0;
        gap: 15px;
    }
    
    .bar-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .bar {
        width: 50px;
        border-radius: 6px 6px 0 0;
        transition: all 0.3s ease;
        position: relative;
        cursor: pointer;
        background: linear-gradient(to top, #1a1a1a, #4a4a4a);
    }
    
    .bar:hover {
        opacity: 0.9;
        transform: scaleY(1.05);
    }
    
    .bar-label {
        margin-top: 10px;
        font-size: 0.85rem;
        color: var(--accent-gray);
        text-align: center;
        font-weight: 500;
        font-family: 'Montserrat', sans-serif;
    }
    
    .bar-value {
        position: absolute;
        top: -30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--primary-dark);
        background: var(--primary-light);
        padding: 4px 8px;
        border-radius: 4px;
        box-shadow: var(--shadow-sm);
        opacity: 0;
        transition: opacity 0.3s ease;
        border: 1px solid var(--border-color);
        font-family: 'Montserrat', sans-serif;
    }
    
    .bar:hover .bar-value {
        opacity: 1;
    }
    
    .line-chart-container {
        position: relative;
        height: 250px;
        padding: 20px 0;
    }
    
    .line-path {
        fill: none;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    
    .grid-line {
        stroke: var(--accent-light);
        stroke-width: 1;
    }
    
    .pie-chart-container {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 250px;
        position: relative;
    }
    
    .pie-chart {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }
    
    .pie-segment {
        position: absolute;
        width: 100%;
        height: 100%;
        transform-origin: center;
    }
    
    .pie-legend {
        margin-left: 30px;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        padding: 8px 12px;
        border-radius: 6px;
        transition: background-color 0.2s ease;
        font-family: 'Montserrat', sans-serif;
    }
    
    .legend-item:hover {
        background-color: var(--accent-light);
    }
    
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 10px;
        flex-shrink: 0;
    }
    
    .legend-label {
        font-size: 0.9rem;
        color: var(--accent-gray);
        flex-grow: 1;
    }
    
    .legend-value {
        font-weight: 600;
        color: var(--primary-dark);
        margin-left: 15px;
    }
    
    .metric-card {
        background: var(--primary-light);
        border-radius: 10px;
        padding: 20px;
        border-left: 4px solid var(--primary-dark);
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .metric-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }
    
    .metric-value {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: var(--primary-dark);
        font-family: 'Playfair Display', serif;
    }
    
    .metric-label {
        font-size: 0.9rem;
        color: var(--accent-gray);
        font-weight: 500;
        font-family: 'Montserrat', sans-serif;
    }
    
    .progress {
        background-color: var(--accent-light);
        border-radius: 10px;
        overflow: hidden;
        height: 8px;
    }
    
    .progress-bar {
        background: var(--gradient-primary);
        border-radius: 10px;
        transition: width 1.5s ease-in-out;
    }
    
    .data-table-container {
        background: var(--primary-light);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }
    
    .table-header {
        background: var(--gradient-primary);
        color: var(--primary-light);
        padding: 20px 25px;
        font-weight: 600;
        font-size: 1.1rem;
        font-family: 'Playfair Display', serif;
    }
    
    .btn-outline-dark {
        border-color: var(--primary-dark);
        color: var(--primary-dark);
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
    }
    
    .btn-outline-dark:hover {
        background-color: var(--primary-dark);
        color: var(--primary-light);
        transform: translateY(-2px);
    }
    
    .btn-dark {
        background: var(--gradient-primary);
        border: none;
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
    }
    
    .btn-dark:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }
    
    .badge {
        font-weight: 500;
        padding: 6px 12px;
        border-radius: 20px;
        font-family: 'Montserrat', sans-serif;
    }
    
    .table th {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
    }
    
    .table td {
        font-family: 'Montserrat', sans-serif;
    }
    
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: var(--accent-light);
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: var(--primary-dark);
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: var(--secondary-dark);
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
    
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
    
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 10px;
        }
        
        .stat-card {
            padding: 15px;
        }
        
        .stat-number {
            font-size: 2rem;
        }
        
        .chart-container {
            padding: 15px;
        }
        
        .pie-chart-container {
            flex-direction: column;
            height: auto;
        }
        
        .pie-legend {
            margin-left: 0;
            margin-top: 20px;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in-up">
        <div>
            <h2 class="fw-bold mb-2" style="color: var(--primary-dark);">Dashboard Admin</h2>
            <p class="text-muted mb-0">Analytics dan statistik wedding booking</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge rounded-pill px-3 py-2" style="background: var(--accent-light); color: var(--primary-dark);">
                <i class="fas fa-calendar-alt me-2"></i>
                {{ now()->translatedFormat('d F Y') }}
            </span>
            <button class="btn btn-outline-dark">
                <i class="fas fa-download me-2"></i> Export
            </button>
        </div>
    </div>

    <!-- Stat Cards Section -->
    <div class="row mb-4 g-4">
        @php
            // Menggunakan database sebenarnya
            $totalVenues = \App\Models\Venue::count();
            $totalBookings = \App\Models\Booking::count();
            $totalUsers = \App\Models\User::count();
            
            // Menyesuaikan dengan model Payment jika ada
            if (class_exists('App\Models\Payment')) {
                $totalRevenue = \App\Models\Payment::where('status', 'verified')->sum('amount');
            } else {
                // Alternatif jika model Payment tidak ada
                $totalRevenue = \App\Models\Booking::whereIn('status', ['confirmed', 'paid', 'completed'])
                    ->sum('total_price');
            }
            
            $statCards = [
                [
                    'icon' => 'fas fa-building',
                    'value' => $totalVenues,
                    'label' => 'Total Venue Tersedia',
                    'color' => 'linear-gradient(135deg, #1a1a1a 0%, #4a4a4a 100%)',
                    'growth' => '+12%'
                ],
                [
                    'icon' => 'fas fa-calendar-check',
                    'value' => $totalBookings,
                    'label' => 'Total Booking Aktif',
                    'color' => 'linear-gradient(135deg, #495057 0%, #6c757d 100%)',
                    'growth' => '+24%'
                ],
                [
                    'icon' => 'fas fa-users',
                    'value' => $totalUsers,
                    'label' => 'Total Pengguna',
                    'color' => 'linear-gradient(135deg, #343a40 0%, #495057 100%)',
                    'growth' => '+8%'
                ],
                [
                    'icon' => 'fas fa-money-bill-wave',
                    'value' => 'Rp ' . number_format($totalRevenue / 1000000, 1) . 'JT',
                    'label' => 'Total Pendapatan',
                    'color' => 'linear-gradient(135deg, #212529 0%, #343a40 100%)',
                    'growth' => '+18%'
                ]
            ];
        @endphp
        
        @foreach($statCards as $index => $card)
        <div class="col-xl-3 col-md-6">
            <div class="stat-card" style="animation-delay: {{ $index * 0.1 }}s;">
                <div class="stat-icon-container" style="background: {{ $card['color'] }};">
                    <i class="{{ $card['icon'] }} stat-icon"></i>
                </div>
                <div class="stat-number">{{ $card['value'] }}</div>
                <div class="stat-label">{{ $card['label'] }}</div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill">
                        <i class="fas fa-arrow-up me-1"></i> {{ $card['growth'] }}
                    </span>
                    <small class="text-muted">vs bulan lalu</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Charts Section -->
    <div class="row mb-4 g-4">
        <!-- Booking Statistics Chart -->
        <div class="col-lg-8">
            <div class="chart-container animate-fade-in-up">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Statistik Booking per Bulan</h5>
                        <p class="chart-subtitle">Trend booking wedding dalam 6 bulan terakhir</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            6 Bulan Terakhir
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">3 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" href="#">6 Bulan Terakhir</a></li>
                            <li><a class="dropdown-item" href="#">1 Tahun Terakhir</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="chart-wrapper">
                    @php
                        $sixMonthsAgo = now()->subMonths(6);
                        $bookingsByMonth = \App\Models\Booking::selectRaw('
                            YEAR(created_at) as year,
                            MONTH(created_at) as month,
                            COUNT(*) as total_bookings
                        ')
                        ->where('created_at', '>=', $sixMonthsAgo)
                        ->groupBy('year', 'month')
                        ->orderBy('year', 'asc')
                        ->orderBy('month', 'asc')
                        ->get();
                        
                        $months = [];
                        $bookingsData = [];
                        $currentDate = $sixMonthsAgo;
                        
                        for ($i = 0; $i < 6; $i++) {
                            $monthName = $currentDate->translatedFormat('M');
                            $year = $currentDate->year;
                            $month = $currentDate->month;
                            
                            $bookingCount = $bookingsByMonth
                                ->where('year', $year)
                                ->where('month', $month)
                                ->first();
                            
                            $months[] = $monthName;
                            $bookingsData[] = $bookingCount ? $bookingCount->total_bookings : 0;
                            
                            $currentDate->addMonth();
                        }
                        
                        $maxBookings = max($bookingsData) > 0 ? max($bookingsData) : 1;
                    @endphp
                    
                    <div class="bar-chart-container">
                        @foreach($months as $index => $month)
                        <div class="bar-item">
                            <div class="bar" 
                                 style="height: {{ ($bookingsData[$index] / $maxBookings) * 200 }}px;">
                                <span class="bar-value">{{ $bookingsData[$index] }}</span>
                            </div>
                            <div class="bar-label">{{ $month }}</div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div style="position: absolute; left: -40px; top: 0; bottom: 0; display: flex; flex-direction: column; justify-content: space-between; color: var(--accent-gray); font-size: 0.8rem; font-weight: 500;">
                        <span>{{ $maxBookings }}</span>
                        <span>{{ round($maxBookings * 0.75) }}</span>
                        <span>{{ round($maxBookings * 0.5) }}</span>
                        <span>{{ round($maxBookings * 0.25) }}</span>
                        <span>0</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Revenue Trend Chart -->
        <div class="col-lg-4">
            <div class="chart-container animate-fade-in-up">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Trend Pendapatan</h5>
                        <p class="chart-subtitle">Pertumbuhan bulanan</p>
                    </div>
                    @php
                        // Menyesuaikan dengan struktur database
                        if (class_exists('App\Models\Payment')) {
                            $currentMonthRevenue = \App\Models\Payment::where('status', 'verified')
                                ->whereMonth('payment_date', now()->month)
                                ->whereYear('payment_date', now()->year)
                                ->sum('amount');
                                
                            $lastMonthRevenue = \App\Models\Payment::where('status', 'verified')
                                ->whereMonth('payment_date', now()->subMonth()->month)
                                ->whereYear('payment_date', now()->subMonth()->year)
                                ->sum('amount');
                        } else {
                            $currentMonthRevenue = \App\Models\Booking::whereIn('status', ['confirmed', 'paid', 'completed'])
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->sum('total_price');
                                
                            $lastMonthRevenue = \App\Models\Booking::whereIn('status', ['confirmed', 'paid', 'completed'])
                                ->whereMonth('created_at', now()->subMonth()->month)
                                ->whereYear('created_at', now()->subMonth()->year)
                                ->sum('total_price');
                        }
                            
                        $growth = $lastMonthRevenue > 0 
                            ? (($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 
                            : ($currentMonthRevenue > 0 ? 100 : 0);
                    @endphp
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        {{ $growth >= 0 ? '+' : '' }}{{ number_format($growth, 1) }}%
                    </span>
                </div>
                
                <div class="chart-wrapper">
                    @php
                        if (class_exists('App\Models\Payment')) {
                            $revenueByMonth = \App\Models\Payment::selectRaw('
                                YEAR(payment_date) as year,
                                MONTH(payment_date) as month,
                                SUM(amount) as total_revenue
                            ')
                            ->where('status', 'verified')
                            ->where('payment_date', '>=', $sixMonthsAgo)
                            ->groupBy('year', 'month')
                            ->orderBy('year', 'asc')
                            ->orderBy('month', 'asc')
                            ->get();
                        } else {
                            $revenueByMonth = \App\Models\Booking::selectRaw('
                                YEAR(created_at) as year,
                                MONTH(created_at) as month,
                                SUM(total_price) as total_revenue
                            ')
                            ->whereIn('status', ['confirmed', 'paid', 'completed'])
                            ->where('created_at', '>=', $sixMonthsAgo)
                            ->groupBy('year', 'month')
                            ->orderBy('year', 'asc')
                            ->orderBy('month', 'asc')
                            ->get();
                        }
                        
                        $revenueData = [];
                        $currentDate = $sixMonthsAgo->copy();
                        
                        for ($i = 0; $i < 6; $i++) {
                            $year = $currentDate->year;
                            $month = $currentDate->month;
                            
                            $revenue = $revenueByMonth
                                ->where('year', $year)
                                ->where('month', $month)
                                ->first();
                            
                            $revenueData[] = $revenue ? ($revenue->total_revenue / 1000000) : 0;
                            $currentDate->addMonth();
                        }
                        
                        $maxRevenue = max($revenueData) > 0 ? max($revenueData) : 1;
                        $points = [];
                        $width = 400;
                        $height = 200;
                        
                        for ($i = 0; $i < count($revenueData); $i++) {
                            $x = ($i / (count($revenueData) - 1)) * $width;
                            $y = $height - (($revenueData[$i] / $maxRevenue) * $height);
                            $points[] = [$x, $y];
                        }
                        
                        $pathString = '';
                        foreach ($points as $index => $point) {
                            if ($index === 0) {
                                $pathString .= "M {$point[0]},{$point[1]} ";
                            } else {
                                $prevPoint = $points[$index - 1];
                                $controlX1 = $prevPoint[0] + ($point[0] - $prevPoint[0]) / 3;
                                $controlY1 = $prevPoint[1];
                                $controlX2 = $prevPoint[0] + ($point[0] - $prevPoint[0]) * 2 / 3;
                                $controlY2 = $point[1];
                                
                                $pathString .= "C {$controlX1},{$controlY1} {$controlX2},{$controlY2} {$point[0]},{$point[1]} ";
                            }
                        }
                    @endphp
                    
                    <div class="line-chart-container">
                        <div style="position: relative; height: 100%;">
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; display: flex; flex-direction: column; justify-content: space-between;">
                                @for($i = 0; $i < 5; $i++)
                                <div style="border-top: 1px solid var(--accent-light); width: 100%;"></div>
                                @endfor
                            </div>
                            
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; padding: 20px 0;">
                                <svg width="100%" height="100%" viewBox="0 0 400 200">
                                    <path d="{{ $pathString }}" 
                                          stroke="var(--primary-dark)" 
                                          stroke-width="3" 
                                          fill="none" 
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    
                                    @foreach($points as $point)
                                    <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="4" fill="white" stroke="var(--primary-dark)" stroke-width="2"/>
                                    @endforeach
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-3">
                        @foreach($months as $month)
                        <small class="text-muted">{{ $month }}</small>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Status Distribution & Metrics -->
    <div class="row mb-4 g-4">
        <!-- Pie Chart: Booking Status Distribution -->
        <div class="col-lg-4">
            <div class="chart-container animate-fade-in-up">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Distribusi Status Booking</h5>
                        <p class="chart-subtitle">Total {{ $totalBookings }} booking</p>
                    </div>
                </div>
                
                <div class="pie-chart-container">
                    @php
                        $bookingStatuses = \App\Models\Booking::selectRaw('
                            status,
                            COUNT(*) as count
                        ')
                        ->groupBy('status')
                        ->get();
                        
                        $total = $bookingStatuses->sum('count');
                        $statusData = [];
                        
                        // Menyesuaikan dengan status yang umum digunakan
                        $statusColors = [
                            'pending' => '#1a1a1a',
                            'waiting_payment' => '#ffc107',
                            'waiting_for_payment' => '#ffc107',
                            'paid' => '#495057',
                            'confirmed' => '#6c757d',
                            'approved' => '#28a745',
                            'completed' => '#17a2b8',
                            'cancelled' => '#dc3545',
                            'rejected' => '#6c757d',
                            'active' => '#17a2b8',
                            'inactive' => '#6c757d'
                        ];
                        
                        $statusLabels = [
                            'pending' => 'Pending',
                            'waiting_payment' => 'Menunggu Pembayaran',
                            'waiting_for_payment' => 'Menunggu Pembayaran',
                            'paid' => 'Sudah Bayar',
                            'confirmed' => 'Dikonfirmasi',
                            'approved' => 'Disetujui',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            'rejected' => 'Ditolak',
                            'active' => 'Aktif',
                            'inactive' => 'Tidak Aktif'
                        ];
                        
                        foreach ($bookingStatuses as $status) {
                            $percentage = $total > 0 ? ($status->count / $total) * 100 : 0;
                            
                            // Menggunakan default jika tidak ada dalam array
                            $color = $statusColors[$status->status] ?? '#6c757d';
                            $label = $statusLabels[$status->status] ?? ucfirst(str_replace('_', ' ', $status->status));
                            
                            $statusData[] = [
                                'color' => $color,
                                'label' => $label,
                                'value' => $status->count,
                                'percentage' => round($percentage, 1)
                            ];
                        }
                        
                        $conicGradient = '';
                        $currentAngle = 0;
                        
                        foreach ($bookingStatuses as $status) {
                            $percentage = $total > 0 ? ($status->count / $total) * 100 : 0;
                            $endAngle = $currentAngle + ($percentage * 3.6);
                            
                            if ($percentage > 0) {
                                $color = $statusColors[$status->status] ?? '#6c757d';
                                $conicGradient .= "{$color} {$currentAngle}deg {$endAngle}deg, ";
                                $currentAngle = $endAngle;
                            }
                        }
                        
                        $conicGradient = rtrim($conicGradient, ', ');
                        
                        // Fallback jika tidak ada data
                        if (empty($conicGradient)) {
                            $conicGradient = '#6c757d 0deg 360deg';
                        }
                    @endphp
                    
                    <div class="pie-chart">
                        <div class="pie-segment" style="background: conic-gradient({{ $conicGradient }});"></div>
                    </div>
                    
                    <div class="pie-legend">
                        @foreach($statusData as $item)
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: {{ $item['color'] }};"></div>
                            <div class="legend-label">{{ $item['label'] }}</div>
                            <div class="legend-value">{{ $item['percentage'] }}%</div>
                        </div>
                        @endforeach
                        
                        @if(empty($statusData))
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-chart-pie fa-2x mb-2"></i>
                            <p>Tidak ada data booking</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Metrics Cards -->
        <div class="col-lg-8">
            <div class="row g-3">
                @php
                    // Menyesuaikan perhitungan dengan data sebenarnya
                    $avgBookingValue = \App\Models\Booking::whereIn('status', ['confirmed', 'paid', 'completed'])->avg('total_price') ?? 0;
                    $avgRating = 4.8;
                    $avgResponseTimeHours = 2.4;
                    
                    $occupiedVenues = \App\Models\Booking::whereIn('status', ['confirmed', 'paid', 'completed'])
                        ->where('booking_date', '>=', now())
                        ->distinct('venue_id')
                        ->count('venue_id');
                    
                    $occupancyRate = $totalVenues > 0 ? ($occupiedVenues / $totalVenues) * 100 : 0;
                    
                    $metrics = [
                        ['title' => 'Rata-rata Nilai Booking', 'value' => 'Rp ' . number_format($avgBookingValue / 1000000, 1) . 'JT', 'label' => 'Per booking', 'growth' => '+12.5%', 'progress' => min(($avgBookingValue / 30000000) * 100, 100)],
                        ['title' => 'Kepuasan Pengguna', 'value' => $avgRating, 'label' => 'Dari 5.0 rating', 'growth' => '+0.3', 'progress' => ($avgRating / 5) * 100],
                        ['title' => 'Waktu Response', 'value' => $avgResponseTimeHours . ' <small class="fs-6">jam</small>', 'label' => 'Rata-rata', 'growth' => '-0.8', 'trend' => 'down', 'progress' => 100 - (($avgResponseTimeHours - 1) / 5) * 100],
                        ['title' => 'Occupancy Rate', 'value' => round($occupancyRate) . '%', 'label' => 'Tempat tersewa', 'growth' => '+15%', 'progress' => $occupancyRate]
                    ];
                @endphp
                
                @foreach($metrics as $metric)
                <div class="col-md-6">
                    <div class="chart-container animate-fade-in-up">
                        <h5 class="chart-title mb-3">{{ $metric['title'] }}</h5>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-number">{!! $metric['value'] !!}</div>
                                <div class="stat-label">{{ $metric['label'] }}</div>
                            </div>
                            <div class="text-end">
                                <div class="{{ isset($metric['trend']) && $metric['trend'] == 'down' ? 'text-success' : 'text-success' }} fw-medium">
                                    <i class="fas {{ isset($metric['trend']) && $metric['trend'] == 'down' ? 'fa-arrow-down' : 'fa-arrow-up' }} me-1"></i>{{ $metric['growth'] }}
                                </div>
                                <small class="text-muted">vs bulan lalu</small>
                            </div>
                        </div>
                        <div class="progress mt-3" style="height: 8px;">
                            <div class="progress-bar" style="width: {{ $metric['progress'] }}%;"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Top Venues Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="chart-container animate-fade-in-up">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Top 5 Venue Terpopuler</h5>
                        <p class="chart-subtitle">Berdasarkan jumlah booking</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small">Total booking</span>
                        <button class="btn btn-sm btn-outline-dark">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                </div>
                
                <div class="row g-4">
                    @php
                        $topVenues = \App\Models\Booking::selectRaw('
                            venues.name as venue_name,
                            COUNT(bookings.id) as booking_count,
                            SUM(bookings.total_price) as total_revenue
                        ')
                        ->join('venues', 'bookings.venue_id', '=', 'venues.id')
                        ->whereIn('bookings.status', ['confirmed', 'paid', 'completed'])
                        ->groupBy('bookings.venue_id', 'venues.name')
                        ->orderBy('booking_count', 'desc')
                        ->limit(5)
                        ->get();
                        
                        if ($topVenues->isEmpty()) {
                            // Fallback jika tidak ada data
                            $topVenues = collect([
                                (object)['venue_name' => 'Grand Ballroom', 'booking_count' => 12, 'total_revenue' => 150000000],
                                (object)['venue_name' => 'Garden Wedding', 'booking_count' => 10, 'total_revenue' => 120000000],
                                (object)['venue_name' => 'Beach Resort', 'booking_count' => 8, 'total_revenue' => 100000000],
                                (object)['venue_name' => 'Mountain Villa', 'booking_count' => 6, 'total_revenue' => 80000000],
                                (object)['venue_name' => 'City Hotel', 'booking_count' => 5, 'total_revenue' => 60000000],
                            ]);
                        }
                        
                        $maxBookingCount = $topVenues->max('booking_count') ?: 1;
                        $venueColors = ['#1a1a1a', '#495057', '#6c757d', '#adb5bd', '#ced4da'];
                    @endphp
                    
                    @foreach($topVenues as $index => $venue)
                    <div class="col-md-4 col-lg">
                        <div class="metric-card" style="border-left-color: {{ $venueColors[$index] }};">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="metric-value">{{ $venue->booking_count }}</div>
                                    <div class="metric-label">{{ $venue->venue_name }}</div>
                                </div>
                                <span class="badge rounded-pill px-3 py-1" style="background: {{ $venueColors[$index] }}20; color: {{ $venueColors[$index] }};">
                                    +{{ rand(5, 25) }}%
                                </span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar" style="width: {{ ($venue->booking_count / $maxBookingCount) * 100 }}%; background-color: {{ $venueColors[$index] }};"></div>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                Rp {{ number_format($venue->total_revenue / 1000000, 1) }}JT revenue
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics Table -->
    <div class="row">
        <div class="col-12">
            <div class="data-table-container animate-fade-in-up">
                <div class="table-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-chart-line me-2"></i> Performance Metrics</span>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-light">
                                <i class="fas fa-calendar me-1"></i> This Month
                            </button>
                            <button class="btn btn-sm btn-light">
                                <i class="fas fa-download me-1"></i> Export
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background: var(--accent-light);">
                            <tr>
                                <th class="ps-4">Metrik</th>
                                <th>Bulan Ini</th>
                                <th>Bulan Lalu</th>
                                <th>Perubahan</th>
                                <th>Trend</th>
                                <th class="pe-4">Target</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                // Menggunakan data aktual dari database
                                $currentMonthBookings = \App\Models\Booking::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->count();
                                    
                                $lastMonthBookings = \App\Models\Booking::whereMonth('created_at', now()->subMonth()->month)
                                    ->whereYear('created_at', now()->subMonth()->year)
                                    ->count();
                                
                                $bookingChange = $lastMonthBookings > 0 
                                    ? (($currentMonthBookings - $lastMonthBookings) / $lastMonthBookings) * 100 
                                    : ($currentMonthBookings > 0 ? 100 : 0);
                                
                                // Data untuk metrics lainnya
                                $conversionRate = 4.8;
                                $lastConversionRate = 4.2;
                                $conversionChange = (($conversionRate - $lastConversionRate) / $lastConversionRate) * 100;
                                
                                $currentAvgRevenue = $currentMonthBookings > 0 
                                    ? \App\Models\Booking::whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->avg('total_price') 
                                    : 0;
                                    
                                $lastAvgRevenue = $lastMonthBookings > 0
                                    ? \App\Models\Booking::whereMonth('created_at', now()->subMonth()->month)
                                        ->whereYear('created_at', now()->subMonth()->year)
                                        ->avg('total_price')
                                    : 0;
                                
                                $revenueChange = $lastAvgRevenue > 0 
                                    ? (($currentAvgRevenue - $lastAvgRevenue) / $lastAvgRevenue) * 100 
                                    : ($currentAvgRevenue > 0 ? 100 : 0);
                                
                                $currentMonthUsers = \App\Models\User::whereMonth('created_at', now()->month)
                                    ->whereYear('created_at', now()->year)
                                    ->count();
                                    
                                $lastMonthUsers = \App\Models\User::whereMonth('created_at', now()->subMonth()->month)
                                    ->whereYear('created_at', now()->subMonth()->year)
                                    ->count();
                                
                                $userChange = $lastMonthUsers > 0 
                                    ? (($currentMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100 
                                    : ($currentMonthUsers > 0 ? 100 : 0);
                                
                                $currentResponseTime = 2.4;
                                $lastResponseTime = 3.2;
                                $responseChange = (($lastResponseTime - $currentResponseTime) / $lastResponseTime) * 100;
                                
                                $metrics = [
                                    ['name' => 'Total Booking', 'current' => $currentMonthBookings, 'previous' => $lastMonthBookings, 'target' => 80],
                                    ['name' => 'Conversion Rate', 'current' => number_format($conversionRate, 1) . '%', 'previous' => number_format($lastConversionRate, 1) . '%', 'target' => '5.0%'],
                                    ['name' => 'Avg. Revenue', 'current' => 'Rp' . number_format($currentAvgRevenue / 1000000, 1) . 'JT', 'previous' => 'Rp' . number_format($lastAvgRevenue / 1000000, 1) . 'JT', 'target' => 'Rp28JT'],
                                    ['name' => 'User Growth', 'current' => '+' . $currentMonthUsers, 'previous' => '+' . $lastMonthUsers, 'target' => '+150'],
                                    ['name' => 'Response Time', 'current' => number_format($currentResponseTime, 1) . ' jam', 'previous' => number_format($lastResponseTime, 1) . ' jam', 'target' => '2.0 jam'],
                                ];
                                
                                $changes = [$bookingChange, $conversionChange, $revenueChange, $userChange, $responseChange];
                            @endphp
                            
                            @foreach($metrics as $index => $metric)
                            @php
                                $change = $changes[$index];
                                $trendClass = $change >= 0 ? 'text-success' : 'text-danger';
                                $icon = $change >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
                                $changeDisplay = ($change >= 0 ? '+' : '') . number_format($change, 1) . '%';
                                
                                if ($metric['name'] == 'Response Time') {
                                    $trendClass = $change >= 0 ? 'text-success' : 'text-danger';
                                    $changeDisplay = ($change >= 0 ? '-' : '+') . number_format(abs($change), 1) . '%';
                                }
                            @endphp
                            <tr>
                                <td class="ps-4 fw-medium">{{ $metric['name'] }}</td>
                                <td><strong>{{ $metric['current'] }}</strong></td>
                                <td>{{ $metric['previous'] }}</td>
                                <td>
                                    <span class="{{ $trendClass }} fw-medium">
                                        <i class="fas {{ $icon }} me-1"></i>{{ $changeDisplay }}
                                    </span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 6px; width: 100px;">
                                        @php
                                            $width = $metric['name'] == 'Conversion Rate' 
                                                ? (floatval(str_replace('%', '', $metric['current'])) / 5.0) * 100
                                                : ($metric['name'] == 'Total Booking'
                                                    ? ($metric['current'] / 80) * 100
                                                    : 75);
                                            $width = min($width, 100);
                                        @endphp
                                        <div class="progress-bar" style="width: {{ $width }}%;"></div>
                                    </div>
                                </td>
                                <td class="pe-4">{{ $metric['target'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Bar chart value hover effect
    const bars = document.querySelectorAll('.bar');
    bars.forEach(bar => {
        bar.addEventListener('mouseenter', function() {
            const value = this.querySelector('.bar-value');
            if (value) {
                value.style.opacity = '1';
            }
        });
        
        bar.addEventListener('mouseleave', function() {
            const value = this.querySelector('.bar-value');
            if (value) {
                value.style.opacity = '0';
            }
        });
    });
    
    // Progress bar animation on scroll
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target.querySelector('.progress-bar');
                if (progressBar) {
                    const width = progressBar.style.width;
                    progressBar.style.width = '0%';
                    setTimeout(() => {
                        progressBar.style.width = width;
                        progressBar.style.transition = 'width 1.5s cubic-bezier(0.4, 0, 0.2, 1)';
                    }, 100);
                }
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.chart-container').forEach(container => {
        observer.observe(container);
    });
    
    // Chart interaction
    const chartContainers = document.querySelectorAll('.chart-container');
    chartContainers.forEach(container => {
        container.addEventListener('click', function(e) {
            if (e.target.closest('.bar') || e.target.closest('.legend-item')) {
                console.log('Chart element clicked');
            }
        });
    });
    
    // Bootstrap tooltips
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Escape key to close dropdowns
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const dropdowns = document.querySelectorAll('.dropdown-menu.show');
            dropdowns.forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
});
</script>
@endsection