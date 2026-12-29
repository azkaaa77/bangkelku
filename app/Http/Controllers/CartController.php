<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ServicePackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $data = $this->serializeCart($request->session()->get('cart', []));

        if ($request->expectsJson()) {
            return response()->json($data);
        }

        return view('public.cart', $data);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:product,service'],
            'id' => ['required', 'integer', 'min:1'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $qty = (int) ($validated['quantity'] ?? 1);
        $key = $validated['type'].':'.$validated['id'];
        $cart = $request->session()->get('cart', []);

        if ($validated['type'] === 'product') {
            $product = Product::active()->findOrFail($validated['id']);
            $currentQty = (int) ($cart[$key]['quantity'] ?? 0);
            if ($product->stock < $currentQty + $qty) {
                return response()->json([
                    'message' => "Stok {$product->name} tersisa {$product->stock} unit.",
                ], 422);
            }
        } else {
            ServicePackage::active()->findOrFail($validated['id']);
        }

        $cart[$key] = [
            'type' => $validated['type'],
            'id' => (int) $validated['id'],
            'quantity' => ($cart[$key]['quantity'] ?? 0) + $qty,
        ];

        $request->session()->put('cart', $cart);

        return response()->json([
            'message' => 'Item ditambahkan ke keranjang.',
            ...$this->serializeCart($cart),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = $request->session()->get('cart', []);
        if (! isset($cart[$validated['key']])) {
            return response()->json($this->serializeCart($cart));
        }

        if ($validated['quantity'] === 0) {
            unset($cart[$validated['key']]);
        } else {
            $entry = $cart[$validated['key']];
            if ($entry['type'] === 'product') {
                $product = Product::active()->find($entry['id']);
                if ($product && $product->stock < $validated['quantity']) {
                    return response()->json([
                        'message' => "Stok {$product->name} tersisa {$product->stock} unit.",
                    ], 422);
                }
            }
            $cart[$validated['key']]['quantity'] = $validated['quantity'];
        }

        $request->session()->put('cart', $cart);

        return response()->json($this->serializeCart($cart));
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
        ]);

        $cart = $request->session()->get('cart', []);
        unset($cart[$validated['key']]);
        $request->session()->put('cart', $cart);

        return response()->json($this->serializeCart($cart));
    }

    /**
     * @param  array<string, array{type: string, id: int, quantity: int}>  $cart
     * @return array{items: array<int, array<string, mixed>>, count: int, total: int}
     */
    private function serializeCart(array $cart): array
    {
        $items = [];
        $total = 0;
        $count = 0;

        foreach ($cart as $key => $entry) {
            $qty = max(1, (int) ($entry['quantity'] ?? 1));
            if (($entry['type'] ?? 'product') === 'service') {
                $service = ServicePackage::active()->find($entry['id']);
                if (! $service) {
                    continue;
                }
                $subtotal = $service->price * $qty;
                $items[] = [
                    'key' => $key,
                    'type' => 'service',
                    'id' => $service->id,
                    'name' => $service->name,
                    'meta' => 'Paket Servis · '.$service->estimated_minutes.' menit',
                    'price' => $service->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                    'image_url' => $service->imageUrl(),
                ];
                $total += $subtotal;
                $count += $qty;
            } else {
                $product = Product::active()->find($entry['id']);
                if (! $product) {
                    continue;
                }
                $subtotal = $product->price * $qty;
                $items[] = [
                    'key' => $key,
                    'type' => 'product',
                    'id' => $product->id,
                    'name' => $product->name,
                    'meta' => $product->sku.' · Stok '.$product->stock,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                    'image_url' => $product->imageUrl(),
                ];
                $total += $subtotal;
                $count += $qty;
            }
        }

        return [
            'items' => $items,
            'count' => $count,
            'total' => $total,
        ];
    }
}
