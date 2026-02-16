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
    Schema::table('payments', function (Blueprint $table) {
        $table->string('invoice_number')->nullable()->after('booking_id');
        $table->string('bank_name')->nullable()->after('proof');
        $table->string('account_name')->nullable()->after('bank_name');
        $table->string('account_number')->nullable()->after('account_name');
        $table->string('proof_image')->nullable()->after('account_number');
        $table->enum('status', ['pending','verified','rejected','paid'])->default('pending')->change();
        $table->timestamp('paid_at')->nullable()->after('status');
        $table->string('transaction_id')->nullable()->after('paid_at');
    });
}

public function down(): void
{
    Schema::table('payments', function (Blueprint $table) {
        $table->dropColumn([
            'invoice_number','bank_name','account_name','account_number',
            'proof_image','paid_at','transaction_id'
        ]);
    });
}

};
