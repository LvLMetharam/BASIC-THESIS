<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DonationSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'age',
        'sex',
        'blood_type',
        'contact_number',
        'email',
        'home_address',
        'donation_type',
        'hospital_name',
        'preferred_date',
        'preferred_time',
        'collection_address',
        'donated_last_3_months',
        'has_medical_conditions',
        'medical_condition_details',
        'taking_medications',
        'medication_details',
        'additional_notes',
        'status',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'donated_last_3_months' => 'boolean',
        'has_medical_conditions' => 'boolean',
        'taking_medications' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}