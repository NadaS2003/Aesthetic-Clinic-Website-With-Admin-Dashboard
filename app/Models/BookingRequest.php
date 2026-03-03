<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/BookingRequest.php
class BookingRequest extends Model
{
    protected $fillable = [
        'patient_name',
        'email',
        'phone',
        'doctor_id',
        'specialty',
        'message',
        'contact_method',
        'status',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}

