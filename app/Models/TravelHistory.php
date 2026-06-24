<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelHistory extends Model
{
    use HasFactory;

    // Field yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'origin_name',
        'destination_name',
        'distance_km',
        'fuel_cost',
        'food_cost',
        'ferry_cost',
        'total_cost',
    ];

    // Relasi ke User (Satu riwayat dimiliki oleh satu User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}