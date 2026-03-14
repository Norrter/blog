<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;

class Update extends Controller
{
    public function __invoke(User $user)
    {
        $data = request()->validate([
            "name" => "required",
            "email" => "required|unique:users,email",
            "password" => "required",
            "role" => "required"
        ]);
        $data['password'] = bcrypt($data['password']);
        $user->update($data);

        return redirect()->route('admin.User.index');
    }
}
