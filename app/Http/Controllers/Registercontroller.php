<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Registercontroller extends Controller
{
    public function register()
    {
        // load kecamatan list for the registration form
        $kecamatan = DB::table('kecamatan')->get();

        return view('register', compact('kecamatan'));
    }
}
