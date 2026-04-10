<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    use HasFactory;

    protected $fillable = ['message_id', 'healthcare_id', 'reply', 'sender_type', 'sender_id'];

    public function message()
    {
        return $this->belongsTo(Message::class);
    }
}
