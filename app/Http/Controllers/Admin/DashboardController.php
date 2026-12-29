<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $appTimezone = (string) config('app.timezone', 'UTC');
        $jakartaNow = Carbon::now('Asia/Jakarta');
        $jakartaToday = $jakartaNow->copy()->startOfDay();

        $monthStartUtc = $jakartaNow->copy()->startOfMonth()->setTimezone($appTimezone);
        $monthEndUtc = $jakartaNow->copy()->endOfMonth()->setTimezone($appTimezone);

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
            ->whereBetween('created_at', [$monthStartUtc, $monthEndUtc])
            ->sum('total_amount');

        $recentTransactions = Transaction::query()
            ->with('mechanic')
            ->latest()
            ->limit(8)
            ->get();

        $dailyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $jakartaToday->copy()->subDays($i);
            $startUtc = $day->copy()->startOfDay()->setTimezone($appTimezone);
            $endUtc = $day->copy()->endOfDay()->setTimezone($appTimezone);

            $dayOrders = Transaction::whereBetween('created_at', [$startUtc, $endUtc])->count();
            $dayRevenue = (int) Transaction::whereBetween('created_at', [$startUtc, $endUtc])
                ->where('payment_status', 'paid')
                ->sum('total_amount');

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

        return response()
            ->view('admin.dashboard', [
                'activeQueueCount' => $activeQueueCount,
                'pendingWaCount' => $pendingWaCount,
                'lowStockCount' => Product::whereColumn('stock', '<=', 'min_stock')->count(),
                'monthlyRevenue' => $monthlyRevenue,
                'lowStockProducts' => $lowStockProducts,
                'recentTransactions' => $recentTransactions,
                'dailyTrend' => $dailyTrend,
                'statusCounts' => $statusCounts,
                'mechanics' => $mechanics,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }
}
