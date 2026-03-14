<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

class IndexController extends Controller
{
    public function __invoke()
    {
        return view('admin.post.index', [
            'posts' => Post::with('category')->latest()->paginate(10),
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }
}
