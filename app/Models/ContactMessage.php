<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_UNREAD = 'unread';
    public const STATUS_READ = 'read';
    public const STATUS_REPLIED = 'replied';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'status',
        'admin_notes',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ContactMessage $contactMessage): void {
            if (filled($contactMessage->email)) {
                $contactMessage->email = strtolower(trim($contactMessage->email));
            }

            if (blank($contactMessage->status)) {
                $contactMessage->status = self::STATUS_UNREAD;
            }
        });

        static::updating(function (ContactMessage $contactMessage): void {
            if (filled($contactMessage->email)) {
                $contactMessage->email = strtolower(trim($contactMessage->email));
            }
        });
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_UNREAD => 'Belum Dibaca',
            self::STATUS_READ => 'Sudah Dibaca',
            self::STATUS_REPLIED => 'Sudah Dibalas',
        ];
    }
}
