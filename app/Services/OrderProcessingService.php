<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\InvoiceTimeline;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderProcessingService
{
    public function __construct(
        protected WhatsAppOrderService $whatsAppOrderService,
    ) {}

    /**
     * Create a transaction from verified database prices inside a DB transaction.
     *
     * @param  array<int, array{type: string, id: int, quantity: int}>  $cartItems
     * @param  array{customer_name: string, customer_phone: string, complaint?: ?string}  $payload
     */
    public function createFromCart(User $user, array $cartItems, array $payload): Transaction
    {
        if ($cartItems === []) {
            throw new RuntimeException('Keranjang belanja masih kosong.');
        }

        return DB::transaction(function () use ($user, $cartItems, $payload): Transaction {
            $totalAmount = 0;
            $hasProduct = false;
            $hasService = false;
            $resolvedItems = [];

            foreach ($cartItems as $entry) {
                $qty = max(1, (int) ($entry['quantity'] ?? 1));
                $type = $entry['type'] ?? 'product';
                $id = (int) ($entry['id'] ?? 0);

                if ($type === 'service') {
                    $service = ServicePackage::active()->findOrFail($id);
                    $subtotal = $service->price * $qty;
                    $totalAmount += $subtotal;
                    $hasService = true;

                    $resolvedItems[] = [
                        'product_id' => null,
                        'service_package_id' => $service->id,
                        'item_type' => 'service',
                        'item_name' => $service->name,
                        'unit_price' => $service->price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                    ];
                } else {
                    $product = Product::active()->findOrFail($id);
                    if ($product->stock < $qty) {
                        throw new RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).");
                    }

                    $subtotal = $product->price * $qty;
                    $totalAmount += $subtotal;
                    $hasProduct = true;

                    $resolvedItems[] = [
                        'product_id' => $product->id,
                        'service_package_id' => null,
                        'item_type' => 'product',
                        'item_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }
            }

            $txType = match (true) {
                $hasProduct && $hasService => 'mixed',
                $hasService => 'service',
                default => 'sparepart',
            };

            $transaction = Transaction::create([
                'invoice_code' => $this->whatsAppOrderService->generateInvoiceCode(),
                'user_id' => $user->id,
                'type' => $txType,
                'status' => 'pending_wa',
                'payment_status' => 'unpaid',
                'customer_name' => $payload['customer_name'],
                'customer_phone' => $payload['customer_phone'],
                'complaint' => $payload['complaint'] ?? null,
                'total_amount' => $totalAmount,
            ]);

            foreach ($resolvedItems as $item) {
                TransactionItem::create($item + ['transaction_id' => $transaction->id]);
            }

            InvoiceTimeline::create([
                'transaction_id' => $transaction->id,
                'user_id' => $user->id,
                'status' => 'pending_wa',
                'title' => 'Pesanan dibuat',
                'description' => 'Menunggu konfirmasi pesanan melalui WhatsApp bengkel.',
            ]);

            return $transaction->load('items', 'timelines');
        });
    }

    /**
     * Update transaction status and deduct product stock atomically when completed/paid.
     */
    public function updateStatus(
        Transaction $transaction,
        User $actor,
        string $newStatus,
        string $paymentStatus,
        ?int $mechanicId = null,
        ?string $timelineNote = null
    ): Transaction {
        return DB::transaction(function () use ($transaction, $actor, $newStatus, $paymentStatus, $mechanicId, $timelineNote): Transaction {
            /** @var Transaction $lockedTx */
            $lockedTx = Transaction::with('items')->lockForUpdate()->findOrFail($transaction->id);
            $oldStatus = $lockedTx->status;

            $shouldDeduct = in_array($newStatus, ['proses', 'selesai', 'lunas'], true) && $lockedTx->stock_deducted_at === null;
            if ($shouldDeduct) {
                foreach ($lockedTx->items as $item) {
                    if ($item->item_type === 'product' && $item->product_id) {
                        /** @var Product|null $product */
                        $product = Product::lockForUpdate()->find($item->product_id);
                        if ($product) {
                            if ($product->stock < $item->quantity) {
                                throw new RuntimeException("Stok {$product->name} tidak cukup untuk diproses.");
                            }
                            $product->decrement('stock', $item->quantity);
                        }
                    }
                }
                $lockedTx->stock_deducted_at = now();
            }

            if ($newStatus === 'dibatalkan' && $lockedTx->stock_deducted_at !== null) {
                foreach ($lockedTx->items as $item) {
                    if ($item->item_type === 'product' && $item->product_id) {
                        Product::lockForUpdate()->whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
                $lockedTx->stock_deducted_at = null;
            }

            $lockedTx->status = $newStatus;
            $lockedTx->payment_status = $paymentStatus;
            if ($mechanicId !== null) {
                $lockedTx->mechanic_id = $mechanicId ?: null;
            }
            $lockedTx->save();

            $statusTitle = Transaction::STATUSES[$newStatus] ?? ucfirst($newStatus);
            InvoiceTimeline::create([
                'transaction_id' => $lockedTx->id,
                'user_id' => $actor->id,
                'status' => $newStatus,
                'title' => 'Status diperbarui: '.$statusTitle,
                'description' => $timelineNote ?: 'Pembaruan status oleh '.$actor->name.'.',
            ]);

            if ($oldStatus !== $newStatus) {
                AuditLog::create([
                    'user_id' => $actor->id,
                    'auditable_type' => Transaction::class,
                    'auditable_id' => $lockedTx->id,
                    'action' => 'status_updated',
                    'old_values' => ['status' => $oldStatus],
                    'new_values' => ['status' => $newStatus, 'payment_status' => $paymentStatus],
                ]);
            }

            return $lockedTx->fresh(['items', 'timelines', 'mechanic']);
        });
    }
}
