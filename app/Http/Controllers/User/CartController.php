<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Orders;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Carts;

class CartController extends Controller
{
     public function index()
    {
        $cartItems = Carts::where('user_id', Auth::id())->with('product')->get();
        return view('user.cart.index', compact('cartItems'));
    }

    // Savatchaga qo‘shish
    public function add(Products $product)
    {
        $cartItem = Carts::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            ['quantity' => \DB::raw('quantity + 1')]
        );

        return redirect()->back()->with('success', $product->name.' savatchaga qo‘shildi!');
    }

    public function checkoutSingle(Request $request, $id)
    {
        $request->validate([
            'delivery_method' => 'required|string',
            'delivery_address' => 'required|string',
            'payment_method' => 'required|string',
            'card_number' => 'nullable|string',
        ]);

        $userId = Auth::id();

        $cartItem = Carts::where('user_id', $userId)
            ->where('id', $id)
            ->with('product')
            ->firstOrFail();

        $totalPrice = $cartItem->product->price * $cartItem->quantity;

        $order = Orders::create([
            'user_id' => $userId,
            'total_price' => $totalPrice,
            'status' => 'ожидающий',

            'delivery_method' => $request->delivery_method,
            'delivery_address' => $request->delivery_address,

            'payment_method' => $request->payment_method,
            'card_number' => $request->payment_method === 'karta'
                ? $request->card_number
                : null,
        ]);

        $order->items()->create([
            'product_id' => $cartItem->product_id,
            'quantity' => $cartItem->quantity,
            'price' => $cartItem->product->price,
        ]);

        $cartItem->delete();

        return redirect()->back()->with('success', 'Buyurtma qabul qilindi!');
    }

    public function remove($id)
    {
        $cartItem = Carts::findOrFail($id);

        // Faqat o‘sha foydalanuvchiga tegishli bo‘lsa o‘chirish
        if ($cartItem->user_id == auth()->id()) {
            $cartItem->delete();
            return redirect()->back()->with('success', 'Mahsulot savatchadan o‘chirildi!');
        }

        return redirect()->back()->with('error', 'Bu mahsulotni o‘chirish mumkin emas!');
    }
}
