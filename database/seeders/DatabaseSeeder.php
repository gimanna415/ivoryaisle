<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Venue;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CREATE ADMIN
        User::create([
            'name' => 'Admin IvoryAisle',
            'email' => 'admin@ivoryaisle.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'email_verified_at' => now()
        ]);

        // 2. CREATE REGULAR USERS
        $users = [];
        $users[] = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '08111222333',
            'email_verified_at' => now()
        ]);

        $users[] = User::create([
            'name' => 'Sari Dewi',
            'email' => 'sari@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '08222333444',
            'email_verified_at' => now()
        ]);

        $users[] = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '08333444555',
            'email_verified_at' => now()
        ]);

        // 3. CREATE VENUES (TEMPAT PERNIKAHAN)
        $venues = [];
        
        $venues[] = Venue::create([
            'name' => 'Grand Ballroom Jakarta',
            'location' => 'Jl. Sudirman No. 1, Jakarta Pusat',
            'capacity' => 500,
            'price' => 75000000,
            'description' => 'Ballroom mewah dengan kapasitas besar, dilengkapi AC, sound system profesional, lighting modern, dan dekorasi elegan. Cocok untuk pernikahan eksklusif.',
            'image' => 'grand-ballroom.jpg',
            'status' => 'available'
        ]);

        $venues[] = Venue::create([
            'name' => 'Garden Palace Bogor',
            'location' => 'Jl. Pajajaran No. 45, Bogor',
            'capacity' => 300,
            'price' => 45000000,
            'description' => 'Taman pernikahan dengan pemandangan alam yang indah, udara sejuk, dan nuansa romantis. Dilengkapi gazebo, kolam ikan, dan area foto.',
            'image' => 'garden-palace.jpg',
            'status' => 'available'
        ]);

        $venues[] = Venue::create([
            'name' => 'Royal Hall Bandung',
            'location' => 'Jl. Dago No. 123, Bandung',
            'capacity' => 400,
            'price' => 60000000,
            'description' => 'Gedung serbaguna dengan desain modern, fasilitas lengkap termasuk ruang VIP, catering area, dan parkir luas.',
            'image' => 'royal-hall.jpg',
            'status' => 'available'
        ]);

        $venues[] = Venue::create([
            'name' => 'Beach Resort Bali',
            'location' => 'Jl. Pantai Kuta, Bali',
            'capacity' => 250,
            'price' => 95000000,
            'description' => 'Resort tepi pantai dengan pemandangan sunset langsung. Perfect untuk pernikahan romantis dengan konsep beach wedding.',
            'image' => 'beach-resort.jpg',
            'status' => 'unavailable' // Sedang renovasi
        ]);

        $venues[] = Venue::create([
            'name' => 'Plaza Surabaya Convention',
            'location' => 'Jl. Tunjungan No. 78, Surabaya',
            'capacity' => 600,
            'price' => 85000000,
            'description' => 'Convention center modern dengan teknologi audio visual canggih, cocok untuk pernikahan besar dan megah.',
            'image' => 'plaza-convention.jpg',
            'status' => 'available'
        ]);

        // 4. CREATE BOOKINGS (PEMESANAN)
        $bookings = [];
        
        // Booking 1: Budi booking Grand Ballroom
        $bookings[] = Booking::create([
            'user_id' => $users[0]->id,
            'venue_id' => $venues[0]->id,
            'booking_date' => Carbon::now()->addDays(30),
            'total_price' => 75000000,
            'status' => 'approved'
        ]);

        // Booking 2: Sari booking Garden Palace
        $bookings[] = Booking::create([
            'user_id' => $users[1]->id,
            'venue_id' => $venues[1]->id,
            'booking_date' => Carbon::now()->addDays(45),
            'total_price' => 45000000,
            'status' => 'paid'
        ]);

        // Booking 3: Ahmad booking Royal Hall
        $bookings[] = Booking::create([
            'user_id' => $users[2]->id,
            'venue_id' => $venues[2]->id,
            'booking_date' => Carbon::now()->addDays(60),
            'total_price' => 60000000,
            'status' => 'pending'
        ]);

        // Booking 4: Budi booking Plaza Surabaya
        $bookings[] = Booking::create([
            'user_id' => $users[0]->id,
            'venue_id' => $venues[4]->id,
            'booking_date' => Carbon::now()->addDays(90),
            'total_price' => 85000000,
            'status' => 'cancelled'
        ]);

        // 5. CREATE PAYMENTS (PEMBAYARAN)
        
        // Payment untuk booking Budi (approved)
        Payment::create([
            'booking_id' => $bookings[0]->id,
            'payment_method' => 'Bank Transfer',
            'payment_date' => Carbon::now()->subDays(5),
            'amount' => 75000000,
            'proof' => 'bukti-transfer-001.jpg',
            'status' => 'verified'
        ]);

        // Payment untuk booking Sari (paid)
        Payment::create([
            'booking_id' => $bookings[1]->id,
            'payment_method' => 'E-wallet',
            'payment_date' => Carbon::now()->subDays(2),
            'amount' => 45000000,
            'proof' => 'bukti-ewallet-002.jpg',
            'status' => 'verified'
        ]);

        // Payment untuk booking Ahmad (pending)
        Payment::create([
            'booking_id' => $bookings[2]->id,
            'payment_method' => 'Bank Transfer',
            'payment_date' => null,
            'amount' => 30000000, // DP 50%
            'proof' => null,
            'status' => 'pending'
        ]);

        // Payment untuk booking cancelled
        Payment::create([
            'booking_id' => $bookings[3]->id,
            'payment_method' => 'Credit Card',
            'payment_date' => Carbon::now()->subDays(10),
            'amount' => 85000000,
            'proof' => 'bukti-cc-003.jpg',
            'status' => 'rejected' // Ditolak karena booking dibatalkan
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('👑 Admin Login: admin@ivoryaisle.com / admin123');
        $this->command->info('👤 User Login: budi@example.com / password123');
    }
}