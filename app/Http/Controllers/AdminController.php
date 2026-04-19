<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $validation = $request->validate([
            "email" => "required",
            "password" => "required"
        ]);
        $admin = User::where(
            [
                "email" => $request->email
            ]
        )->first();

        if (!$admin) {
            return redirect('admin-login')->with("message", "User not found");
        }
        session(['admin' => $admin]);
        return redirect('dashboard');
    }

    public function dashboard()
    {
        // dd(session('admin'));
        if (session()->has('admin')) {
            $admin = session('admin');
            return view('admin.dashboard', ["name" => $admin['first_name']]);
        } else {
            return redirect('admin-login');
        }
    }
}
