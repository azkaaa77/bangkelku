<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Str;

class WhatsAppOrderService
{
    public function generateInvoiceCode(): string
    {
        do {
            $code = sprintf(
                'INV-%s-%s',
                Str::upper(Str::random(4)),
                Str::upper(Str::random(4))
            );
        } while (Transaction::where('invoice_code', $code)->exists());

        return $code;
    }

    public function buildMessage(Transaction $transaction): string
    {
        $transaction->loadMissing('items');

        $lines = [
            'Halo '.config('workshop.name').', saya ingin konfirmasi pesanan:',
            'Kode Invoice: '.$transaction->invoice_code,
            'Nama: '.$transaction->customer_name,
            'No. HP: '.$transaction->customer_phone,
        ];

        $lines[] = '';
        $lines[] = 'Rincian Item:';

        foreach ($transaction->items as $item) {
            $lines[] = sprintf(
                '- %s x%d (Rp %s)',
                $item->item_name,
                $item->quantity,
                number_format($item->subtotal, 0, ',', '.')
            );
        }

        if ($transaction->complaint) {
            $lines[] = '';
            $lines[] = 'Keluhan: '.$transaction->complaint;
        }

        $lines[] = '';
        $lines[] = 'Estimasi Total: Rp '.number_format($transaction->total_amount, 0, ',', '.');
        $lines[] = 'Pesanan Saya: '.route('orders.index', ['invoice' => $transaction->invoice_code]);

        return implode("\n", $lines);
    }

    public function buildWhatsAppUrl(Transaction $transaction): string
    {
        $phone = preg_replace('/\D+/', '', (string) config('workshop.whatsapp_number')) ?? '6281234567890';
        $message = $this->buildMessage($transaction);

        return 'https://wa.me/'.$phone.'?text='.rawurlencode($message);
    }
}
