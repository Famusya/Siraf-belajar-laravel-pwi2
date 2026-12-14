<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Faaris Muhammad Syafiiq';
        return view('pages.sapa', ['nama' => $nama]);
    }
}
