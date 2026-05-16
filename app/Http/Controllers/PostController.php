<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function index()
    {

        $heroPost = Post::latest()->first();

        $posts = Post::latest()
            ->skip(1)
            ->paginate(7);

        return view('posts', compact('heroPost', 'posts'));
    }
}
