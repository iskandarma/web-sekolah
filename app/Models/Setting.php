<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'school_name',
        'slogan',
        'logo',
        'favicon',
        'hero_image',
        'address',
        'phone',
        'email',
        'maps',
        'facebook',
        'instagram',
        'youtube',
        'principal_name',
        'principal_position',
        'principal_photo',
        'principal_message',
        'vision',
        'mission',
        'school_values',
    ];

    /**
     * Build active social media links with fallback when none are configured.
     *
     * @return array<int, array{label: string, url: string, icon: string}>
     */
    public function socialLinks(): array
    {
        $platforms = [
            ['field' => 'facebook', 'label' => 'Facebook', 'icon' => 'facebook'],
            ['field' => 'instagram', 'label' => 'Instagram', 'icon' => 'instagram'],
            ['field' => 'youtube', 'label' => 'YouTube', 'icon' => 'youtube'],
        ];

        $links = [];

        foreach ($platforms as $platform) {
            $url = self::normalizeExternalUrl($this->{$platform['field']});
            if ($url !== null) {
                $links[] = [
                    'label' => $platform['label'],
                    'url' => $url,
                    'icon' => $platform['icon'],
                ];
            }
        }

        return $links;
    }

    /**
     * Extract an embeddable map URL from either an iframe snippet or a direct embed URL.
     */
    public function mapEmbedUrl(): ?string
    {
        $raw = trim((string) $this->maps);
        if ($raw === '') {
            return null;
        }

        if (preg_match('/<iframe\b[^>]*\bsrc=["\']([^"\']+)["\']/i', $raw, $matches) === 1) {
            return self::normalizeExternalUrl($matches[1]);
        }

        $url = self::normalizeExternalUrl($raw);
        if ($url !== null && (str_contains($url, '/maps/embed') || str_contains($url, 'output=embed'))) {
            return $url;
        }

        return null;
    }

    /**
     * Resolve a direct clickable map URL when the saved value is a share link rather than an embed.
     */
    public function mapLinkUrl(): ?string
    {
        $raw = trim((string) $this->maps);
        if ($raw === '' || str_contains(strtolower($raw), '<iframe')) {
            return null;
        }

        return self::normalizeExternalUrl($raw);
    }

    public static function normalizeExternalUrl(?string $value): ?string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '#') {
            return null;
        }

        if (preg_match('#^https?://#i', $trimmed) === 1) {
            return filter_var($trimmed, FILTER_VALIDATE_URL) ? $trimmed : null;
        }

        if (preg_match('/^[a-z0-9.-]+\.[a-z]{2,}(\/.*)?$/i', $trimmed) === 1) {
            $withScheme = 'https://' . $trimmed;

            return filter_var($withScheme, FILTER_VALIDATE_URL) ? $withScheme : null;
        }

        return null;
    }
}
