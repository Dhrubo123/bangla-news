<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSectionPost extends Model
{
    use HasFactory;
    protected $fillable = ['homepage_section_source_id', 'post_id', 'display_order'];
    public function source() { return $this->belongsTo(HomepageSectionSource::class, 'homepage_section_source_id'); }
    public function post() { return $this->belongsTo(Post::class); }
}
