<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Mail\UserPasswordMail;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Mail;


class Store extends Controller
{
    public function __invoke()
    {
        $data = request()->validate([
            "name" => "required",
            "email" => "required|unique:users,email",
            "password" => "required",
            "role" => "required"
        ]);
        Mail::to($data['email'])->send(new UserPasswordMail($data));
        $data['password'] = bcrypt($data['password']);
        User::firstOrCreate(['email' => $data['email']],$data);

        return redirect()->route('admin.User.index');
    }
}
