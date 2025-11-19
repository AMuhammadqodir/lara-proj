<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Orders;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Models\Carts;

class OrdersController extends Controller
{
    public function index()
    {
        $orders = Orders::where('user_id', Auth::id())
        ->selectRaw('DATE(created_at) as date, SUM(total_price) as total_price, MAX(status) as status')
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->get();
        return view('user.orders.index', compact('orders'));
    }

    public function show($date)
    {
        $userId = Auth::id();

        // Sana bo‘yicha barcha buyurtmalarni olish
        $orders = Orders::where('user_id', $userId)
            ->whereDate('created_at', $date)
            ->with('items.product')
            ->get();

        if ($orders->isEmpty()) {
            abort(404, 'Bu sanada buyurtma topilmadi.');
        }

        // Umumiy ma’lumot
        $totalPrice = $orders->sum('total_price');
        $status = $orders->last()->status; // oxirgi buyurtmaning statusi
        $createdAt = $orders->last()->created_at;

        return view('user.orders.show', compact('orders', 'totalPrice', 'status', 'createdAt'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        // Foydalanuvchi savatchasidagi mahsulotlar
        $cartItems = Carts::where('user_id', $userId)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Savatcha bo‘sh!');
        }

        // Umumiy narxni hisoblash
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $totalPrice += $item->product->price * $item->quantity;
        }

        // Buyurtmani yaratish
        $order = Orders::create([
            'user_id' => $userId,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // Order itemlarni saqlash (agar `order_items` jadvali bo‘lsa)
        foreach ($cartItems as $item) {
            if(!$item->product) continue; 

            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // Savatchani tozalash
        Carts::where('user_id', $userId)->delete();

        return redirect()->route('user.orders.show', $order->id)
            ->with('success', 'Buyurtma muvaffaqiyatli yaratildi!');
    }
}
