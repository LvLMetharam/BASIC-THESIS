<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodInventoryBatch extends Model
{
    protected $fillable = [
        'hospital_name',
        'blood_type',
        'quantity',
        'collected_at',
        'expiry_date',
        'status',
        'donation_id',
    ];
}