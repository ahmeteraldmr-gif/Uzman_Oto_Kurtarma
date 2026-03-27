<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Comment::create([
            'gallery_item_id' => $id,
            'user_name' => $request->input('user_name'),
            'content' => $request->input('content'),
            'is_approved' => false, // Requires admin approval
        ]);

        return back()->with('success', 'Yorumunuz gonderildi, onaylandıktan sonra görünecektir.');
    }
}
