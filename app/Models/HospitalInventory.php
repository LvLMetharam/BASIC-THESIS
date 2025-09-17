<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalInventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_name',
        'latitude',
        'longitude',
        'supply_a',
        'supply_b',
        'supply_o',
        'supply_ab',
    ];
}
