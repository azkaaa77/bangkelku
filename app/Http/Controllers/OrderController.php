<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $orders = Transaction::query()
            ->with(['items', 'timelines', 'mechanic'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $selectedCode = strtoupper(trim((string) $request->query('invoice', '')));
        $selectedOrder = $selectedCode !== ''
            ? $orders->firstWhere('invoice_code', $selectedCode)
            : $orders->first();

        return view('public.orders', [
            'orders' => $orders,
            'selectedOrder' => $selectedOrder ?? $orders->first(),
        ]);
    }
}
