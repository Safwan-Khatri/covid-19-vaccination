<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, hospital, patient
        'address',
        'phone',
        'date_of_birth',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
        ];
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class, 'patient_id');
    }

    public function covidTests()
    {
        return $this->hasMany(CovidTest::class, 'patient_id');
    }

    public function hospital()
    {
        return $this->hasOne(Hospital::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isHospital()
    {
        return $this->role === 'hospital';
    }

    public function isPatient()
    {
        return $this->role === 'patient';
    }

    public function getAge()
    {
        if (!$this->date_of_birth) {
            return null;
        }
        
        return $this->date_of_birth->age;
    }

    public function canGetVaccination()
    {
        $age = $this->getAge();
        return $age !== null && $age >= 18; // Minimum age 18 for vaccination
    }
}
