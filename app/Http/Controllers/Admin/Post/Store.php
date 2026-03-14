<?php

namespace App\Http\Controllers\Admin\Post;

use App\Http\Controllers\Controller;
use App\Http\Services\PostService;
use App\Models\Post;
use App\Models\PostTag;

class Store extends Controller
{
    public function __invoke(PostService $service)
    {
        $data = request()->validate([
            "title" => "required|string",
            "content" => "required|string",
            "category_id" => "required|integer",
            "published" => "nullable|boolean",
            "tags" => "nullable|array",
            "image" => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $service->store($data);
        return redirect()->route('admin.Post.index');
    }

}
