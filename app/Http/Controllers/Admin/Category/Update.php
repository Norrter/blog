<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;

class Update extends Controller
{
    public function __invoke(Category $category)
    {
        $data = request()->validate([
            "title" => "required|string"
        ]);
        $category->Update($data);
        return redirect()->route('admin.category.index');
    }
}
