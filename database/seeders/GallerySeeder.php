<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            '228a3f63-e9f1-48a6-9011-7f976d007c2a.jpg',
            '2b108c29-6271-4ed8-a262-9feb5bbc670d.jpg',
            '2c8e7e49-8bf8-45c2-99e4-dce8f7b26b31.jpg',
            '6c3655cf-2671-47e7-aef6-72ea789baf12.jpg',
            '78c54745-6afa-43ae-9b79-7a80ba2f3d98.jpg',
            '7ac3a145-2fd3-48fd-b5f6-5204fcc33e3c.jpg',
            '7f406a8d-13fb-4e3c-9fac-bcb89aac0268.jpg',
            '819aeb3b-d4c3-4394-985f-8148bcd3c157.jpg',
            '974be60b-c6aa-43fd-9ca4-3c58b1ef57e0.jpg',
            'b0796096-844b-467c-90ff-2475560529b7.jpg',
            'ea735dc7-9c68-4280-b448-df98a9f1ac78.jpg',
            'f63883f0-5620-43af-bdec-432461793cd6.jpg',
            'f1d141fc-2e12-4795-9bd6-e4c78e760cda.jpg',
            'd3dcaa3c-3a0c-44b9-8eba-21142f6ce4ab.jpg'
        ];

        foreach ($images as $img) {
            \App\Models\GalleryItem::create([
                'image_path' => $img,
                'description' => 'Sahadan Kareler'
            ]);
        }
    }
}
