<?php

namespace App\Http\Controllers;

use App\Models\Post;

class ArtikelController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        return view('articles.index', compact('posts'));
    }

    public function show(Post $post)
    {
        return view('articles.show', compact('post'));
    }
}
