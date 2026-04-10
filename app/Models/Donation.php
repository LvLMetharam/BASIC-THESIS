<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'blood_type',
        'donated_at',
        'quantity',
        'expiry_date',
        'hospital_id',
        'hospital_name',
    ];

    protected $casts = [
        'donated_at' => 'datetime',
        'expiry_date' => 'datetime',
    ];

    public function donor()
    {
        return $this->belongsTo(\App\Models\Donor::class, 'donor_id');
    }
}