<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Resident Model
 *
 * Represents a barangay resident with their personal information
 * and associated certificates and appointments.
 *
 * @property int $id
 * @property string $full_name
 * @property string $address
 * @property string $birthdate
 * @property string $civil_status
 * @property string $email
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'address',
        'birthdate',
        'civil_status',
        'email',
    ];

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get all certificate logs for this resident.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(CertificateLog::class);
    }

    /**
     * Get all appointments for this resident.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get the resident's age based on birthdate.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->birthdate ? $this->birthdate->age : null;
    }
}

