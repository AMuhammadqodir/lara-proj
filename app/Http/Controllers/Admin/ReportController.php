<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        // Umumiy buyurtmalar
        $totalOrders = Orders::count();

        // Tugallangan buyurtmalar
        $completedOrders = Orders::where('status', 'завершенный')->count();

        // Jami daromad (faqat completed holatdagilar)
        $totalRevenue = Orders::where('status', 'завершенный')->sum('total_price');

        // Eng ko‘p sotilgan mahsulotlar
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->with('product')
            ->get();

        return view('admin.reports.index', compact(
            'totalOrders',
            'completedOrders',
            'totalRevenue',
            'topProducts'
        ));
    }
}
