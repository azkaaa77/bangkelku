@extends('layouts.public')

@section('title', 'Keranjang & Booking | '.config('workshop.name'))

@section('content')
    <section id="cart-page" data-authenticated="{{ auth()->check() ? '1' : '0' }}" class="pt-10 pb-20 lg:pb-28">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Ringkasan Pesanan</p>
                    <h1 class="mt-2 font-display text-3xl sm:text-5xl uppercase tracking-[2px] text-ink">
                        KERANJANG &amp; BOOKING
                    </h1>
                </div>
                <a href="{{ route('products.index') }}" class="font-mono text-xs uppercase tracking-[2px] text-silver hover:text-ink hover:underline">
                    Tambah Sparepart Lain
                </a>
            </div>

            @if($errors->any())
                <div role="alert" class="mt-6 rounded-[2px] border border-primary workshop-surface-texture px-5 py-3 text-sm text-ink">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
                    <div id="cart-items-list">
                        @if(empty($items))
                            <div class="rounded-[2px] border border-hairline bg-surface-soft p-6 text-center text-sm text-muted">
                                Keranjang Anda masih kosong. Pilih sparepart atau paket servis terlebih dahulu.
                            </div>
                        @else
                            @foreach($items as $item)
                                <div class="flex items-start justify-between gap-4 border-b border-hairline py-4 last:border-b-0">
                                    <div class="min-w-0 flex-1">
                                        <p class="font-display text-lg uppercase tracking-wider text-ink truncate">{{ $item['name'] }}</p>
                                        <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ $item['meta'] }}</p>
                                        <p class="mt-1 font-mono text-sm tabular-nums whitespace-nowrap text-body">
                                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" data-cart-qty="{{ $item['key'] }}" data-qty="{{ $item['quantity'] - 1 }}" aria-label="Kurangi jumlah" class="btn-icon-circle !w-9 !h-9 text-xs">-</button>
                                        <span class="w-6 text-center font-mono text-xs tabular-nums text-ink">{{ $item['quantity'] }}</span>
                                        <button type="button" data-cart-qty="{{ $item['key'] }}" data-qty="{{ $item['quantity'] + 1 }}" aria-label="Tambah jumlah" class="btn-icon-circle !w-9 !h-9 text-xs">+</button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-[2px] border border-hairline workshop-surface-texture p-6 space-y-6 min-w-0">
                    <div class="flex items-center justify-between border-b border-hairline pb-4">
                        <span class="font-mono text-xs uppercase tracking-[2px] text-muted">Estimasi Total</span>
                        <span id="cart-total-amount" class="font-mono text-2xl tabular-nums whitespace-nowrap text-ink">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div id="cart-guest-notice" class="{{ auth()->check() || empty($items) ? 'hidden' : '' }} rounded-[2px] border border-dark-red bg-surface-soft p-5 space-y-4">
                        <p class="text-sm text-body">Masuk atau daftar terlebih dahulu untuk melanjutkan checkout via WhatsApp. Isi keranjang Anda tetap tersimpan.</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('login') }}" class="btn-pill !text-[11px] !px-5">Masuk</a>
                            <a href="{{ route('register') }}" class="btn-pill btn-pill-muted !text-[11px] !px-5">Daftar Akun</a>
                        </div>
                    </div>

                    @auth
                        <form id="cart-checkout-form" method="POST" action="{{ route('checkout.store') }}" class="{{ empty($items) ? 'hidden' : '' }} space-y-4">
                            @csrf
                            <div>
                                <label for="co_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Pemesan</label>
                                <input id="co_name" name="customer_name" type="text" required value="{{ auth()->user()->name }}" class="input-underline">
                            </div>
                            <div>
                                <label for="co_phone" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nomor WhatsApp</label>
                                <input id="co_phone" name="customer_phone" type="text" required value="{{ auth()->user()->phone }}" placeholder="0812xxxxxxxx" class="input-underline">
                            </div>
                            <div>
                                <label for="co_complaint" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Keluhan / Catatan</label>
                                <textarea id="co_complaint" name="complaint" rows="2" placeholder="Opsional: jelaskan keluhan motor atau jadwal kedatangan" class="input-box mt-2"></textarea>
                            </div>
                            <button type="submit" class="btn-pill w-full">Checkout via WhatsApp</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
