<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

   protected $fillable = [
    'booking_id',
    'invoice_number', // <-- ini
    'payment_method',
    'payment_date',
    'amount',
    'proof',
    'bank_name',
    'account_name',
    'account_number',
    'proof_image',
    'status',
    'paid_at',
    'transaction_id'
];


    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'paid_at' => 'datetime'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}