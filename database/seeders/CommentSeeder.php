<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GalleryItem;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $galleryItems = GalleryItem::all();
        
        foreach ($galleryItems as $item) {
            Comment::create([
                'gallery_item_id' => $item->id,
                'user_name' => 'Ahmet Yılmaz',
                'content' => 'Harika hizmet, çok hızlı geldiniz!',
                'is_approved' => true
            ]);
            
            Comment::create([
                'gallery_item_id' => $item->id,
                'user_name' => 'Mehmet Can',
                'content' => 'Fatih Bey ve ekibine teşekkürler.',
                'is_approved' => true
            ]);
        }
    }
}
