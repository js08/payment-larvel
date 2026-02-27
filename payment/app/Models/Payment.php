<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- 1. ADD THIS LINE

class Payment extends Model
{
    use HasFactory; // <--- 2. USE THIS INSIDE THE CLASS

    // We tell Laravel which columns it's allowed to write to
    protected $fillable = [
        'transaction_id',
        'store_id',
        'pump_id',
        'amount',
        'currency',
        'status'
    ];

    // This tells Laravel to treat the ID as a string (UUID)
    protected $keyType = 'string';
}
