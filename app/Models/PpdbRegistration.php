<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PpdbRegistration extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'registration_number',
        'name',
        'email',
        'phone',
        'origin_school',
        'message',
        'status',
        'admin_notes',
    ];

    protected static function booted(): void
    {
        static::creating(function (PpdbRegistration $registration): void {
            if (filled($registration->email)) {
                $registration->email = strtolower(trim($registration->email));
            }

            if (blank($registration->status)) {
                $registration->status = self::STATUS_PENDING;
            }

            if (blank($registration->registration_number)) {
                $registration->registration_number = self::generateRegistrationNumber();
            }
        });

        static::updating(function (PpdbRegistration $registration): void {
            if (filled($registration->email)) {
                $registration->email = strtolower(trim($registration->email));
            }
        });
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu Verifikasi',
            self::STATUS_VERIFIED => 'Terverifikasi',
            self::STATUS_ACCEPTED => 'Diterima',
            self::STATUS_REJECTED => 'Ditolak',
        ];
    }

    public static function generateRegistrationNumber(): string
    {
        $prefix = 'PPDB-' . now()->format('Y') . '-';

        do {
            $candidate = $prefix . strtoupper(Str::random(6));
        } while (static::withTrashed()->where('registration_number', $candidate)->exists());

        return $candidate;
    }
}
