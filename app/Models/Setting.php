<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    public static function getJson(string $key, array $default = []): array
    {
        try {
            $row = static::query()->where('key', $key)->first();
            $current = is_array($row?->value) ? $row->value : [];

            return array_replace($default, $current);
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function putJson(string $key, array $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}