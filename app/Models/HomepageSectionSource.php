<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSectionSource extends Model
{
    use HasFactory;
    protected $fillable = ['category_id', 'source_type', 'selection_mode', 'post_limit', 'display_order'];

    public function section() { return $this->belongsTo(HomepageSection::class, 'homepage_section_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function sectionPosts() { return $this->hasMany(HomepageSectionPost::class)->orderBy('display_order'); }
    public function manualPosts() { return $this->belongsToMany(Post::class, 'homepage_section_posts')->withPivot('display_order')->orderBy('homepage_section_posts.display_order'); }
}
