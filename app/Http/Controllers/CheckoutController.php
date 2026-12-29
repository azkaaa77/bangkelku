<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\OrderProcessingService;
use App\Services\WhatsAppOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(
        protected OrderProcessingService $orderProcessingService,
        protected WhatsAppOrderService $whatsAppOrderService,
    ) {}

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:32'],
            'complaint' => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = array_values($request->session()->get('cart', []));
        if ($cart === []) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Keranjang belanja masih kosong.'], 422);
            }

            return back()->withErrors(['cart' => 'Keranjang belanja masih kosong.']);
        }

        try {
            $transaction = $this->orderProcessingService->createFromCart(
                Auth::user(),
                $cart,
                $validated
            );
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        $request->session()->forget('cart');

        $confirmationUrl = route('orders.confirmation', $transaction->invoice_code);
        $whatsappUrl = $this->whatsAppOrderService->buildWhatsAppUrl($transaction);

        if ($request->expectsJson()) {
            return response()->json([
                'invoice_code' => $transaction->invoice_code,
                'confirmation_url' => $confirmationUrl,
                'whatsapp_url' => $whatsappUrl,
            ], 201);
        }

        return redirect($confirmationUrl);
    }

    public function confirmation(Transaction $transaction): View
    {
        $user = Auth::user();
        if (! $user || (! $user->isStaff() && $transaction->user_id !== $user->id)) {
            abort(403);
        }

        $transaction->load(['items', 'timelines', 'mechanic']);

        return view('public.order-confirmation', [
            'transaction' => $transaction,
            'whatsappUrl' => $this->whatsAppOrderService->buildWhatsAppUrl($transaction),
            'whatsappMessage' => $this->whatsAppOrderService->buildMessage($transaction),
        ]);
    }
}
