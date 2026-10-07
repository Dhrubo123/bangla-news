<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaTrash extends Model
{
    use HasFactory;

    protected $table = 'media_trash';

    protected $fillable = ['original_path', 'trash_path', 'media_type', 'owner_type', 'owner_id', 'metadata', 'deleted_by', 'deleted_at', 'expires_at'];

    protected function casts(): array
    {
        return ['metadata' => 'array', 'deleted_at' => 'datetime', 'expires_at' => 'datetime'];
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
