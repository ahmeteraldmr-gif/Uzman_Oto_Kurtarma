<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\GalleryItem;

class GalleryController extends Controller
{
    public function index()
    {
        $images = GalleryItem::with(['comments' => function($query) {
            $query->where('is_approved', true);
        }])->latest()->get();
        
        return view('pages.gallery', compact('images'));
    }
}
