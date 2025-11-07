<?php

namespace App\Http\Controllers;

use App\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('news.index', compact('news'));
    }

    public function show($id)
    {
        $item = News::where('id', $id)->where('is_published', true)->firstOrFail();
        return view('news.show', compact('item'));
    }
}
