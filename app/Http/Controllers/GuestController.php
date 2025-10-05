<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index() {
        return view('home');
    }

    public function tentang() {
        return view('tentang');
    }

    public function pengaduan() {
        return view('pengaduan');
    }

    public function kontak() {
        return view('kontak');
    }
}
