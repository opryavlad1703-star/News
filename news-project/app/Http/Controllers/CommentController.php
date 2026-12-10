<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'news_id' => 'required|exists:news,id',
            'body' => 'required|string|max:1000',
        ]);

        $request->user()->comments()->create($validated);

        return back();
    }

    public function destroy(Comment $comment)
    {
        if (auth()->id() === $comment->user_id) {
            $comment->delete();
        }
        return back();
    }
}