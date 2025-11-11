<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    $users = User::with('profile')->get();
    $produks = Produk::with('user')->paginate(5);
    return view('dashboard', compact('users', 'produks'));
}

}
