<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Wishlist;

class HomeController extends Controller
{
    public function index()
    {
        // Barcha mahsulotlarni olish
        $products = Products::all();
        $wishlist = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();

        return view('user.home', compact('products', 'wishlist'));
    }
}
