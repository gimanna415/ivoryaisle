<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Pastikan tidak ada data yang tidak valid sebelum migration
    DB::statement("UPDATE bookings SET status = 'pending' WHERE status NOT IN ('pending','verified','rejected','paid')");

    // Tambah 'waiting_payment' ke enum
    DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending','waiting_payment','verified','rejected','paid') DEFAULT 'pending'");
}

public function down(): void
{
    DB::statement("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending','verified','rejected','paid') DEFAULT 'pending'");
}

};
