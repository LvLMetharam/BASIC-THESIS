<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalBloodInventory extends Model
{
    use HasFactory;

    protected $table = 'hospital_blood_inventory';

    protected $fillable = [
        'hospital_name',
        'blood_type',
        'units_available',
        'last_checked_at',
        'expiry_date',
        'latitude',
        'longitude',
    ];

    public $timestamps = false;
}
