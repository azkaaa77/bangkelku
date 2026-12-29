<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'invoice_code',
    'user_id',
    'mechanic_id',
    'type',
    'status',
    'payment_status',
    'customer_name',
    'customer_phone',
    'complaint',
    'notes',
    'total_amount',
    'stock_deducted_at',
])]
class Transaction extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending_wa' => 'Menunggu Konfirmasi WA',
        'antre' => 'Antre',
        'proses' => 'Proses Pengerjaan',
        'selesai' => 'Selesai',
        'lunas' => 'Lunas / Diambil',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'integer',
            'stock_deducted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(Mechanic::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(InvoiceTimeline::class)->orderBy('created_at');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderMessage::class)->orderBy('created_at');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function maskedCustomerName(): string
    {
        $parts = preg_split('/\s+/', trim($this->customer_name)) ?: [];
        $masked = array_map(function (string $part): string {
            if (mb_strlen($part) <= 2) {
                return mb_substr($part, 0, 1).'*';
            }

            return mb_substr($part, 0, 2).str_repeat('*', max(2, mb_strlen($part) - 2));
        }, $parts);

        return implode(' ', $masked);
    }

    public function maskedCustomerPhone(): string
    {
        $digits = preg_replace('/\D+/', '', $this->customer_phone) ?? '';
        if (strlen($digits) <= 6) {
            return '****';
        }

        return substr($digits, 0, 4).str_repeat('*', strlen($digits) - 7).substr($digits, -3);
    }
}
