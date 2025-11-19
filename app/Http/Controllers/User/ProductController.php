<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;

class ProductController extends Controller
{
    public function show(Products $product)
    {
        return view('user.products.show', compact('product'));
    }
}
