<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;

class Store extends Controller
{
    public function __invoke()
    {
        $data = request()->validate([
            "title" => "required|string"
        ]);
        category::firstOrCreate($data);
        return redirect()->route('admin.category.index');
    }
}
