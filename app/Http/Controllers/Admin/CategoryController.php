<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ['Điện thoại', 'Máy tính bảng', 'Laptop'];
        return view('admin.categories.index', compact('categories'));
    }
}