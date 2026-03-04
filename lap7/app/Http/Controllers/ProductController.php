<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function list()
    {
        $products = [
            ['name' => 'iPhone 15', 'price' => 25000000],
            ['name' => 'Samsung A54', 'price' => 9000000],
            ['name' => 'Macbook Pro', 'price' => 32000000],
            ['name' => 'Tai nghe Bluetooth', 'price' => 1500000],
        ];

        return view('products', compact('products'));
    }
}