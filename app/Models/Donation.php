<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    // Kung table name mo ay "donations", optional na ito
    protected $table = 'donations';

    protected $fillable = [
        'donor_id',
        'hospital_id',
        'blood_type',
        'quantity',
    ];

    // Relationships
    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
