<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Return all settings as a key => value associative array.
     *
     * @return array<string, string>
     */
    public static function allMap(): array
    {
        if (!Schema::hasTable('site_settings')) {
            return [];
        }

        return static::query()
            ->pluck('value', 'key')
            ->map(fn ($v): string => (string) ($v ?? ''))
            ->all();
    }

    /**
     * Persist multiple settings by key.
     *
     * @param array<string, mixed> $pairs
     */
    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['value' => (string) ($value ?? '')]
            );
        }
    }
}
