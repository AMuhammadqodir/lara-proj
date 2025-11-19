<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistItems = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('user.wishlist', compact('wishlistItems'));
    }

    public function add(Products $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id
        ]);

        return redirect()->back()->with('success', 'Mahsulot sevimlilarga qo‘shildi!');
    }

    public function remove($id)
    {
        $item = Wishlist::findOrFail($id);

        if ($item->user_id == Auth::id()) {
            $item->delete();
            return redirect()->back()->with('success', 'Mahsulot wishlistdan o‘chirildi!');
        }

        return redirect()->back()->with('error', 'Bu mahsulotni o‘chirish mumkin emas!');
    }
}
