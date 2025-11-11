<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua user + profil-nya
        $users = User::with('profile')->get();

        // Kirim ke tampilan
        return view('users.index', compact('users'));
    }
}
