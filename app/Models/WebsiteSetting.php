<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
    ];

    public static function get(string $key,mixed $default = null): mixed {
        return static::query()
            ->where('key', $key)
            ->value('value') ?? $default;
    }

    public static function set(string $key, mixed $value, string $type = 'text', string $group = 'general'): self {
        return static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'group' => $group,
            ]
        );
    }
}
