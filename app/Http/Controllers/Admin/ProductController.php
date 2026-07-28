<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            ['id' => 1, 'name' => 'iPhone 15', 'price' => 20000000],
            ['id' => 2, 'name' => 'MacBook Pro', 'price' => 35000000],
        ];
        return view('admin.products.index', compact('products'));
    }
}