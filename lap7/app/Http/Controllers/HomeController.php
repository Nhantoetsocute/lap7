<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function multiplication($n)
    {
        $result = [];

        for ($i = 1; $i <= 10; $i++) {
            $result[] = "$n x $i = " . ($n * $i);
        }

        return view('multiplication', compact('n', 'result'));
    }
}