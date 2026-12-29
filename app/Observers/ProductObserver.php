<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    public function created(Product $product): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => Product::class,
            'auditable_id' => $product->id,
            'action' => 'created',
            'old_values' => null,
            'new_values' => [
                'sku' => $product->sku,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
            ],
        ]);
    }

    public function updated(Product $product): void
    {
        $tracked = ['price', 'stock', 'min_stock', 'is_active'];
        $changes = array_intersect_key($product->getChanges(), array_flip($tracked));

        if ($changes === []) {
            return;
        }

        $oldValues = [];
        foreach (array_keys($changes) as $key) {
            $oldValues[$key] = $product->getOriginal($key);
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => Product::class,
            'auditable_id' => $product->id,
            'action' => 'updated',
            'old_values' => $oldValues,
            'new_values' => $changes,
        ]);
    }

    public function deleted(Product $product): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => Product::class,
            'auditable_id' => $product->id,
            'action' => 'deleted',
            'old_values' => [
                'sku' => $product->sku,
                'name' => $product->name,
                'stock' => $product->stock,
            ],
            'new_values' => null,
        ]);
    }
}
