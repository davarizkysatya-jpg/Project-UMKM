<?php

namespace App\Http\Controllers;

class kategoricontroller extends Controller
{
    //
    public function index()
    {
        return view('Kategori');
    }

    public function admin()
    {
        return view('admin-kategori');
    }
}
