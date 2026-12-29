<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeQueueCount = Transaction::whereIn('status', ['antre', 'proses'])->count();
        $pendingWaCount = Transaction::where('status', 'pending_wa')->count();
        $lowStockProducts = Product::query()
            ->with('category')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $monthlyRevenue = Transaction::query()
            ->where('payment_status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        $recentTransactions = Transaction::query()
            ->with('mechanic')
            ->latest()
            ->limit(8)
            ->get();

        $dailyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayOrders = Transaction::whereDate('created_at', $day)->count();
            $dayRevenue = (int) Transaction::whereDate('created_at', $day)->where('payment_status', 'paid')->sum('total_amount');
            $dailyTrend[] = [
                'label' => $day->format('d/m'),
                'orders' => $dayOrders,
                'revenue' => $dayRevenue,
            ];
        }

        $statusCounts = [];
        foreach (Transaction::STATUSES as $key => $label) {
            $statusCounts[] = [
                'key' => $key,
                'label' => $label,
                'count' => Transaction::where('status', $key)->count(),
            ];
        }

        $mechanics = Mechanic::query()
            ->withCount(['transactions as active_jobs_count' => fn ($q) => $q->whereIn('status', ['antre', 'proses'])])
            ->orderByDesc('active_jobs_count')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'activeQueueCount' => $activeQueueCount,
            'pendingWaCount' => $pendingWaCount,
            'lowStockCount' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
            'monthlyRevenue' => $monthlyRevenue,
            'lowStockProducts' => $lowStockProducts,
            'recentTransactions' => $recentTransactions,
            'dailyTrend' => $dailyTrend,
            'statusCounts' => $statusCounts,
            'mechanics' => $mechanics,
        ]);
    }
}
