<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'vaccine_type',
        'vaccination_date',
        'dose_number',
        'hospital_id',
        'vaccine_type_id',
    ];

    protected $casts = [
        'vaccination_date' => 'date',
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
