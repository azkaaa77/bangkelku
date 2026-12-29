@extends('layouts.public')

@section('title', 'Konfirmasi Pesanan '.$transaction->invoice_code.' | '.config('workshop.name'))

@section('content')
    <section class="pt-12 pb-20 lg:pb-28">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 sm:p-10">
                <span class="inline-block rounded-full border border-success/50 bg-canvas/70 px-3 py-1 font-mono text-[11px] uppercase tracking-[2px] text-success">
                    Pesanan Tercatat
                </span>
                <h1 class="mt-4 font-display text-3xl sm:text-4xl uppercase tracking-[2px] text-ink">
                    INVOICE {{ $transaction->invoice_code }}
                </h1>
                <p class="mt-3 text-base text-body">
                    Data pesanan dan booking servis Anda sudah tersimpan. Lanjutkan konfirmasi ke WhatsApp admin bengkel agar unit atau sparepart segera disiapkan.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="btn-pill">
                        Kirim Pesan ke WhatsApp
                    </a>
                    <button type="button" data-copy-target="wa-message-preview" class="btn-pill btn-pill-muted">
                        Salin Pesan
                    </button>
                    <a href="{{ route('orders.index', ['invoice' => $transaction->invoice_code]) }}" class="font-mono text-xs uppercase tracking-[2px] text-silver hover:text-ink hover:underline px-2 py-2">
                        Lihat di Pesanan Saya
                    </a>
                </div>

                <div class="mt-8 border-t border-hairline pt-6">
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Pratinjau Pesan WhatsApp</p>
                    <pre id="wa-message-preview" class="mt-3 whitespace-pre-wrap rounded-[2px] border border-hairline bg-canvas/80 p-4 font-mono text-xs text-body leading-relaxed">{{ $whatsappMessage }}</pre>
                </div>
            </div>
        </div>
    </section>
@endsection
