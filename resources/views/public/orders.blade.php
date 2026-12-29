@extends('layouts.public')

@section('title', 'Pesanan Saya | '.config('workshop.name'))

@section('content')
    <section class="pt-12 pb-20 lg:pb-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-hairline pb-8">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Akun Pelanggan</p>
                    <h1 class="mt-2 font-display text-3xl sm:text-5xl uppercase tracking-[2px] text-ink">
                        PESANAN SAYA
                    </h1>
                </div>
                <p class="font-mono text-xs uppercase tracking-[2px] text-muted tabular-nums whitespace-nowrap">
                    Total {{ $orders->count() }} pesanan
                </p>
            </div>

            @if(session('status'))
                <div role="status" class="mt-6 rounded-[2px] border border-success workshop-surface-texture px-5 py-3 text-sm text-ink">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mt-6 rounded-[2px] border border-primary workshop-surface-texture px-5 py-3 text-sm text-ink">
                    {{ $errors->first() }}
                </div>
            @endif

            @if($orders->isEmpty())
                <div class="mt-10 rounded-[2px] border border-hairline workshop-surface-texture p-10 text-center">
                    <p class="font-display text-2xl uppercase tracking-[2px] text-ink">Belum Ada Pesanan</p>
                    <p class="mt-2 text-sm text-muted">Pilih sparepart atau paket servis terlebih dahulu untuk membuat pesanan.</p>
                    <div class="mt-6">
                        <a href="{{ route('products.index') }}" class="btn-pill">Jelajahi Katalog</a>
                    </div>
                </div>
            @else
                <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Order List -->
                    <aside class="lg:col-span-4 space-y-3 min-w-0">
                        @foreach($orders as $order)
                            @php $isSelected = $selectedOrder && $selectedOrder->id === $order->id; @endphp
                            <a href="{{ route('orders.index', ['invoice' => $order->invoice_code]) }}" class="block rounded-[2px] border p-5 transition-colors {{ $isSelected ? 'border-primary bg-dark-red/15' : 'border-hairline workshop-surface-texture hover:border-hairline-strong' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-sm tabular-nums whitespace-nowrap text-ink">{{ $order->invoice_code }}</span>
                                    <span class="rounded-full border px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-wider whitespace-nowrap {{ in_array($order->status, ['selesai', 'lunas']) ? 'border-success/50 text-success' : 'border-primary/60 text-ink' }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </div>
                                <div class="mt-3 flex items-baseline justify-between gap-2">
                                    <span class="font-mono text-xs text-muted tabular-nums">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    <span class="font-mono text-sm tabular-nums whitespace-nowrap text-ink">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </div>
                            </a>
                        @endforeach
                    </aside>

                    <!-- Selected Order Detail + Step Progress + Mechanic Contact + Chat -->
                    @if($selectedOrder)
                        @php
                            $steps = [
                                'pending_wa' => 'Konfirmasi WA',
                                'antre' => 'Antre',
                                'proses' => 'Proses Servis',
                                'selesai' => 'Selesai',
                                'lunas' => 'Lunas / Diambil',
                            ];
                            $stepKeys = array_keys($steps);
                            $currentIdx = array_search($selectedOrder->status, $stepKeys, true);
                        @endphp
                        <div class="lg:col-span-8 space-y-6 min-w-0">
                            <!-- Header & Step-by-Step Progress -->
                            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 sm:p-8">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-hairline pb-6">
                                    <div>
                                        <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Detail Pesanan</p>
                                        <h2 class="mt-1 font-mono text-2xl tabular-nums whitespace-nowrap text-ink">{{ $selectedOrder->invoice_code }}</h2>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <span class="rounded-full border px-3 py-1 font-mono text-xs uppercase tracking-wider whitespace-nowrap {{ in_array($selectedOrder->status, ['selesai', 'lunas']) ? 'border-success/50 text-success' : 'border-primary/60 text-ink' }}">
                                            {{ $selectedOrder->statusLabel() }}
                                        </span>
                                        <a href="{{ route('orders.confirmation', $selectedOrder->invoice_code) }}" class="btn-pill btn-pill-muted !min-h-[38px] !px-4 !text-[11px]">
                                            Kirim Ulang WA
                                        </a>
                                    </div>
                                </div>

                                <!-- Step-by-Step Progress Tracker -->
                                <div class="mt-6">
                                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver mb-4">Progres Pengerjaan</p>
                                    @if($selectedOrder->status === 'dibatalkan')
                                        <div class="rounded-[2px] border border-primary bg-canvas/70 p-4 text-sm text-ink">
                                            Pesanan ini dibatalkan.
                                        </div>
                                    @else
                                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                                            @foreach($steps as $key => $label)
                                                @php
                                                    $idx = array_search($key, $stepKeys, true);
                                                    $reached = $currentIdx !== false && $idx <= $currentIdx;
                                                @endphp
                                                <div class="rounded-[2px] border p-3 {{ $reached ? 'border-primary bg-dark-red/20' : 'border-hairline bg-canvas/50' }}">
                                                    <span class="font-mono text-[10px] uppercase tracking-wider tabular-nums {{ $reached ? 'text-primary' : 'text-muted' }}">
                                                        0{{ $idx + 1 }}
                                                    </span>
                                                    <p class="mt-1 font-mono text-[11px] uppercase tracking-wider {{ $reached ? 'text-ink' : 'text-muted' }}">
                                                        {{ $label }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Customer & Assigned Mechanic Info -->
                                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-hairline pt-6">
                                    <div class="rounded-[2px] border border-hairline bg-canvas/60 p-5 min-w-0">
                                        <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Kontak Pelanggan</p>
                                        <p class="mt-2 font-display text-xl uppercase text-ink">{{ $selectedOrder->customer_name }}</p>
                                        <p class="mt-1 font-mono text-xs tabular-nums text-body">{{ $selectedOrder->customer_phone }}</p>
                                        @if($selectedOrder->complaint)
                                            <p class="mt-3 text-sm text-muted border-t border-hairline pt-3">{{ $selectedOrder->complaint }}</p>
                                        @endif
                                    </div>

                                    <div class="rounded-[2px] border border-hairline bg-canvas/60 p-5 min-w-0">
                                        <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Mekanik Pelaksana</p>
                                        @if($selectedOrder->mechanic)
                                            <div class="mt-3 flex items-center gap-4">
                                                <div class="h-14 w-14 shrink-0 overflow-hidden rounded-[2px] border border-dark-red bg-surface-soft">
                                                    @if($selectedOrder->mechanic->photoUrl())
                                                        <img src="{{ $selectedOrder->mechanic->photoUrl() }}" alt="{{ $selectedOrder->mechanic->name }}" class="w-full h-full object-cover object-center block">
                                                    @else
                                                        <div class="flex h-full w-full items-center justify-center font-display text-lg uppercase text-ink">
                                                            {{ mb_substr($selectedOrder->mechanic->name, 0, 2) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-display text-xl uppercase text-ink truncate">{{ $selectedOrder->mechanic->name }}</p>
                                                    <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ $selectedOrder->mechanic->specialty ?: 'Teknisi Bengkel' }}</p>
                                                    @if($selectedOrder->mechanic->phone)
                                                        <div class="mt-2 flex flex-wrap items-center gap-3">
                                                            <a href="tel:{{ $selectedOrder->mechanic->phone }}" class="font-mono text-xs tabular-nums text-silver hover:text-ink underline">
                                                                {{ $selectedOrder->mechanic->phone }}
                                                            </a>
                                                            @php
                                                                $mechWa = preg_replace('/^0/', '62', preg_replace('/\D+/', '', $selectedOrder->mechanic->phone) ?? '');
                                                            @endphp
                                                            @if($mechWa)
                                                                <a href="https://wa.me/{{ $mechWa }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-dark-red px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-wider text-ink hover:border-primary">
                                                                    WhatsApp Mekanik
                                                                </a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <p class="mt-3 text-sm text-muted">Menunggu penugasan mekanik dari kepala bengkel atau kasir.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Items & Total -->
                            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 sm:p-8">
                                <h3 class="font-display text-xl uppercase tracking-[2px] text-ink">Rincian Item &amp; Layanan</h3>
                                <div class="mt-4 divide-y divide-hairline">
                                    @foreach($selectedOrder->items as $item)
                                        <div class="py-3 flex items-center justify-between gap-4">
                                            <div class="min-w-0">
                                                <p class="text-base text-ink">{{ $item->item_name }}</p>
                                                <p class="font-mono text-[11px] uppercase tracking-wider text-muted tabular-nums">
                                                    {{ $item->item_type === 'service' ? 'Paket Servis' : 'Sparepart' }} · {{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                                </p>
                                            </div>
                                            <span class="font-mono text-sm tabular-nums whitespace-nowrap text-ink">
                                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 border-t border-hairline pt-4 flex items-center justify-between">
                                    <span class="font-mono text-xs uppercase tracking-[2px] text-muted">Total</span>
                                    <span class="font-mono text-xl tabular-nums whitespace-nowrap text-ink">
                                        Rp {{ number_format($selectedOrder->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
