<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = ['image_path', 'description'];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
