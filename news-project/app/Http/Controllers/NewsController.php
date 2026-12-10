<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('user')->latest()->get();
        return view('news.index', compact('news'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $request->user()->news()->create($validated);

        return redirect()->route('news.index');
    }

    public function show(News $news)
    {
        $news->load('comments.user');
        return view('news.show', compact('news'));
    }

    public function destroy(News $news)
    {
        if (auth()->id() === $news->user_id) {
            $news->delete();
        }
        return redirect()->route('news.index');
    }
}