<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Borrowing extends Controller
{
    public function index(){
        $borrows = Borrow::with('book')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view('pinjaman.pinjaman', compact('borrows'));
    }
}
