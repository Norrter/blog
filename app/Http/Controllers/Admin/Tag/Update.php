<?php

namespace App\Http\Controllers\Admin\Tag;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;

class Update extends Controller
{
    public function __invoke(Tag $tag)
    {
        $data = request()->validate([
            "title" => "required|string"
        ]);
        $tag->Update($data);
        return redirect()->route('admin.tag.index');

    }
}
