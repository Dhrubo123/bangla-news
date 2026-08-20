<?php

namespace App\Models;

use App\Support\CmsCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    use HasFactory;
    protected $fillable = ['key', 'title_bn', 'template_key', 'category_id', 'layout_variant', 'post_limit', 'display_order', 'is_active', 'background_color', 'heading_color', 'settings'];
    protected function casts(): array { return ['is_active' => 'boolean', 'settings' => 'array']; }
    protected static function booted(): void { static::saved(fn () => CmsCache::clear()); static::deleted(fn () => CmsCache::clear()); }
    public function category() { return $this->belongsTo(Category::class); }
    public function sources() { return $this->hasMany(HomepageSectionSource::class)->orderBy('display_order'); }
    public function scopeActive($query) { return $query->where('is_active', true); }
}
