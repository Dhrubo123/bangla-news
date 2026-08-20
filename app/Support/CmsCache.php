<?php
namespace App\Support;use Illuminate\Support\Facades\Cache;
class CmsCache{public const KEYS=['cms.menu','cms.ticker','cms.ads','cms.sections','cms.home','cms.settings'];public static function clear():void{foreach(self::KEYS as $key)Cache::forget($key);}}
