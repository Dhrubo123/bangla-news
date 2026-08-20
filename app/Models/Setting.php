<?php

namespace App\Models;

use App\Support\CmsCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];
    protected static function booted(): void { static::saved(fn () => CmsCache::clear()); static::deleted(fn () => CmsCache::clear()); }
    public static function values(): array { return Cache::remember('cms.settings', 3600, fn () => static::query()->pluck('value', 'key')->all()); }
    public static function valueFor(string $key, ?string $default = null): ?string { return static::values()[$key] ?? $default; }
}
