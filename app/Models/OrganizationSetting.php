<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OrganizationSetting extends Model
{
    protected $fillable = ['name', 'bank_name', 'account_number', 'account_holder', 'default_amount', 'theme_color'];

    public const DEFAULT_COLOR = '#0B3B32';

    // [warna gelap untuk sidebar, warna untuk tombol]; digelapkan agar teks putih tetap terbaca.
    public function themeShades(): ?array
    {
        $color = $this->theme_color;

        if (! $color || strcasecmp($color, self::DEFAULT_COLOR) === 0 || ! preg_match('/^#[0-9a-f]{6}$/i', $color)) {
            return null;
        }

        return [self::darken($color, 9), self::darken($color, 4.8)];
    }

    private static function darken(string $hex, float $contrast): string
    {
        $rgb = array_map('hexdec', str_split(substr($hex, 1), 2));
        $luminance = function (array $rgb): float {
            [$r, $g, $b] = array_map(function ($c) {
                $c /= 255;

                return $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
            }, $rgb);

            return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
        };

        while (1.05 / ($luminance($rgb) + 0.05) < $contrast) {
            $rgb = array_map(fn ($c) => (int) floor($c * 0.93), $rgb);
        }

        return sprintf('#%02X%02X%02X', ...$rgb);
    }

    protected function casts(): array
    {
        return ['expires_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::addGlobalScope('own', function ($query) {
            if (auth()->hasUser()) {
                $query->whereKey(auth()->user()->organization_id);
            }
        });

        static::creating(function (OrganizationSetting $organization) {
            $organization->join_code ??= Str::upper(Str::random(8));
            $organization->expires_at ??= now()->addMonthsNoOverflow(6);
        });
    }
}
