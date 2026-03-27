<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['gallery_item_id', 'user_name', 'content', 'is_approved'];

    public function galleryItem()
    {
        return $this->belongsTo(GalleryItem::class);
    }
}
