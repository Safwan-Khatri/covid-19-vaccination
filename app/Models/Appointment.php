<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'hospital_id',
        'appointment_time',
        'status',
        'type',
        'notes',
        'vaccine_type_id',
    ];

    protected $casts = [
        'appointment_time' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function vaccineType()
    {
        return $this->belongsTo(VaccineType::class);
    }
}
