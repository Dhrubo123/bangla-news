<?php
namespace App\Models; use Illuminate\Database\Eloquent\Factories\HasFactory; use Illuminate\Database\Eloquent\Model;use App\Support\CmsCache;
class EPaper extends Model { use HasFactory; protected $table='e_papers'; protected $fillable=['title','cover_image','pdf_file','publication_date','is_active']; protected function casts(): array{return ['publication_date'=>'date','is_active'=>'boolean'];} protected static function booted(){static::saved(fn()=>CmsCache::clear());static::deleted(fn()=>CmsCache::clear());} public function scopeActive($query){return $query->where('is_active',true);} }
