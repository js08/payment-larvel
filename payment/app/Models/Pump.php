<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- 1. ADD THIS LINE

class Pump extends Model
{
    use HasFactory; // <--- 2. USE THIS INSIDE THE CLASS
    protected $fillable = ['store_id', 'pump_number', 'status'];

    // RELATIONSHIP: A pump belongs to a specific store
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
