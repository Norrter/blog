<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;

class Destroy extends Controller
{
    public function __invoke(User $user)
    {
        $user->delete();

        return redirect()->route('admin.User.index')->with('success', 'Пользователь успешно удален!');
    }
}
