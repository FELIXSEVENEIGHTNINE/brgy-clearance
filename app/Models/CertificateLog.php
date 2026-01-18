<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * CertificateLog Model
 *
 * Represents a record of issued certificates with tracking information.
 *
 * @property int $id
 * @property int $resident_id
 * @property string $certificate_type
 * @property string $control_number
 * @property string $issued_by
 * @property string $pdf_path
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class CertificateLog extends Model
{
    use HasFactory;

    const TYPE_BARANGAY_CLEARANCE = 'barangay_clearance';
    const TYPE_RESIDENCY = 'residency';
    const TYPE_INDIGENCY = 'indigency';

    protected $fillable = [
        'resident_id',
        'certificate_type',
        'control_number',
        'issued_by',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the resident associated with this certificate.
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    /**
     * Get all available certificate types.
     */
    public static function getTypes(): array
    {
        return [
            self::TYPE_BARANGAY_CLEARANCE => 'Barangay Clearance',
            self::TYPE_RESIDENCY => 'Residency Certificate',
            self::TYPE_INDIGENCY => 'Indigency Certificate',
        ];
    }
}

