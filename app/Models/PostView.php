<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostView extends Model
{
    use HasFactory;

    protected $table = 'post_view_events';

    public const CREATED_AT = null;
    public const UPDATED_AT = null;

    protected $fillable = ['post_id', 'viewed_at'];

    protected function casts(): array
    {
        return ['viewed_at' => 'datetime'];
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
