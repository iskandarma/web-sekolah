<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class AcademicProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'icon',
        'description',
        'content',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (AcademicProgram $program): void {
            if (blank($program->slug) && filled($program->name)) {
                $program->slug = self::generateUniqueSlug($program->name);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function iconOptions(): array
    {
        return [
            'flask' => 'Sains / Laboratorium (Flask)',
            'globe' => 'Sosial / Global (Globe)',
            'cpu' => 'Teknologi / Robotika (CPU)',
            'book' => 'Bahasa / Literasi (Book)',
            'graduation' => 'Akademik Umum (Graduation)',
            'sparkles' => 'Program Unggulan (Sparkles)',
            'compass' => 'Eksplorasi / Minat (Compass)',
            'target' => 'Fokus / Kompetensi (Target)',
            'trending' => 'Pengembangan / Karier (Trending)',
            'users' => 'Kolaborasi / Organisasi (Users)',
            'trophy' => 'Prestasi / Pembinaan (Trophy)',
        ];
    }

    public static function generateUniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'program-akademik';
        $slug = $base;
        $counter = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
