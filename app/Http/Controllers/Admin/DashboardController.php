<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $paidStatuses = [
            Order::STATUS_DIBAYAR,
            Order::STATUS_DIPROSES,
            Order::STATUS_DIKIRIM,
            Order::STATUS_SELESAI,
        ];

        $todayRevenue = (int) Order::whereIn('status', $paidStatuses)
            ->whereDate('created_at', today())
            ->sum('total');

        $newOrdersCount = Order::whereIn('status', [
            Order::STATUS_MENUNGGU_PEMBAYARAN,
            Order::STATUS_DIBAYAR,
        ])->count();

        $lowStockVariants = ProductVariant::with('product')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(6)
            ->get();

        $newCustomersCount = User::where('role', 'pelanggan')
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->count();

        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        $topProducts = OrderItem::select('product_id', 'product_name', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(price * qty) as total_sales'))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $dailySalesRaw = Order::whereIn('status', $paidStatuses)
            ->whereDate('created_at', '>=', now()->subDays(29))
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(total) as revenue'))
            ->groupBy('day')
            ->pluck('revenue', 'day')
            ->toArray();

        $chartDays = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartDays[] = [
                'label' => now()->subDays($i)->format('d/m'),
                'revenue' => (int) ($dailySalesRaw[$date] ?? 0),
            ];
        }

        return view('admin.dashboard', compact(
            'todayRevenue',
            'newOrdersCount',
            'lowStockVariants',
            'newCustomersCount',
            'recentOrders',
            'topProducts',
            'chartDays'
        ));
    }
}
