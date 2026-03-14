<?php
namespace App\Http\Controllers\Admin\Tag;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;

class Store extends Controller
{
    public function __invoke()
    {
        $data = request()->validate([
            "title" => "required|string"
        ]);
        Tag::firstOrCreate($data);
        return redirect()->route('admin.tag.index');

    }
}
