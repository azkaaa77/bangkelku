@extends('layouts.admin')

@section('title', 'Ringkasan Operasional | '.config('workshop.name'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Operasional Bengkel</p>
            <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">RINGKASAN HARI INI</h1>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="btn-pill !text-[11px]">Kelola Antrean</a>
    </div>

    <!-- KPI Cards with Sparkline Accents -->
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Antrean Aktif</p>
                <span class="h-2 w-2 rounded-full bg-primary"></span>
            </div>
            <p class="mt-3 font-mono text-3xl tabular-nums whitespace-nowrap text-ink">{{ $activeQueueCount }}</p>
            <p class="mt-2 font-mono text-[10px] uppercase tracking-wider text-silver">Status Antre &amp; Proses</p>
        </div>
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Menunggu WA</p>
                <span class="h-2 w-2 rounded-full bg-dark-red"></span>
            </div>
            <p class="mt-3 font-mono text-3xl tabular-nums whitespace-nowrap text-primary">{{ $pendingWaCount }}</p>
            <p class="mt-2 font-mono text-[10px] uppercase tracking-wider text-silver">Perlu Konfirmasi Kasir</p>
        </div>
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Stok Menipis</p>
                <span class="h-2 w-2 rounded-full {{ $lowStockCount > 0 ? 'bg-primary' : 'bg-success' }}"></span>
            </div>
            <p class="mt-3 font-mono text-3xl tabular-nums whitespace-nowrap {{ $lowStockCount > 0 ? 'text-primary' : 'text-ink' }}">{{ $lowStockCount }}</p>
            <p class="mt-2 font-mono text-[10px] uppercase tracking-wider text-silver">Di Bawah Batas Minimum</p>
        </div>
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Omzet Lunas Bulan Ini</p>
                <span class="h-2 w-2 rounded-full bg-success"></span>
            </div>
            <p class="mt-3 font-mono text-2xl tabular-nums whitespace-nowrap text-success">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
            <p class="mt-2 font-mono text-[10px] uppercase tracking-wider text-silver">{{ now()->format('F Y') }}</p>
        </div>
    </div>

    <!-- Visual Analytics Row: 7-Day Order Trend + Status Distribution -->
    <div class="mt-8 grid grid-cols-1 xl:grid-cols-12 gap-8">
        <section class="xl:col-span-7 rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[2px] text-silver">Aktivitas 7 Hari Terakhir</p>
                    <h2 class="mt-1 font-display text-xl uppercase tracking-[2px] text-ink">Volume Order Harian</h2>
                </div>
                <span class="font-mono text-xs tabular-nums text-silver">
                    Total {{ collect($dailyTrend)->sum('orders') }} order
                </span>
            </div>
            @php
                $maxOrders = max(1, (int) collect($dailyTrend)->max('orders'));
            @endphp
            <div class="mt-6 grid grid-cols-7 gap-3 items-end h-40">
                @foreach($dailyTrend as $day)
                    @php
                        $heightPct = max(8, (int) round(($day['orders'] / $maxOrders) * 100));
                    @endphp
                    <div class="flex flex-col items-center justify-end h-full gap-2 min-w-0">
                        <span class="font-mono text-[11px] tabular-nums text-ink">{{ $day['orders'] }}</span>
                        <div class="w-full max-w-[36px] bg-canvas/70 border border-hairline h-24 flex items-end overflow-hidden rounded-[2px]">
                            <div class="w-full bg-gradient-to-t from-dark-red to-primary transition-all duration-300" style="height: {{ $heightPct }}%"></div>
                        </div>
                        <span class="font-mono text-[10px] tabular-nums text-muted">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="xl:col-span-5 rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="border-b border-hairline pb-4">
                <p class="font-mono text-[10px] uppercase tracking-[2px] text-silver">Distribusi Antrean</p>
                <h2 class="mt-1 font-display text-xl uppercase tracking-[2px] text-ink">Status Order Saat Ini</h2>
            </div>
            @php
                $totalStatus = max(1, (int) collect($statusCounts)->sum('count'));
            @endphp
            <div class="mt-5 space-y-3">
                @foreach($statusCounts as $row)
                    @php $pct = (int) round(($row['count'] / $totalStatus) * 100); @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-mono uppercase tracking-wider text-body">{{ $row['label'] }}</span>
                            <span class="font-mono tabular-nums text-ink">{{ $row['count'] }}</span>
                        </div>
                        <div class="h-1.5 w-full bg-canvas/80 border border-hairline overflow-hidden">
                            <div class="h-full bg-primary" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Recent Transactions & Mechanic Workload + Low Stock -->
    <div class="mt-8 grid grid-cols-1 xl:grid-cols-12 gap-8">
        <section class="xl:col-span-7 rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 class="font-display text-xl uppercase tracking-[2px] text-ink">Transaksi Terbaru</h2>
                <a href="{{ route('admin.transactions.index') }}" class="font-mono text-xs uppercase tracking-[2px] text-silver hover:text-ink hover:underline">Semua</a>
            </div>
            <div class="mt-4 divide-y divide-hairline">
                @forelse($recentTransactions as $tx)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-mono text-sm tabular-nums whitespace-nowrap text-ink">{{ $tx->invoice_code }}</p>
                            <p class="text-sm text-muted truncate">{{ $tx->customer_name }} · {{ $tx->customer_phone }}</p>
                        </div>
                        <div class="flex items-center gap-4 shrink-0">
                            <span class="rounded-full border border-dark-red px-2.5 py-0.5 font-mono text-[11px] uppercase tracking-wider whitespace-nowrap text-silver">{{ $tx->statusLabel() }}</span>
                            <span class="font-mono text-sm tabular-nums whitespace-nowrap text-ink">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-sm text-muted">Belum ada transaksi tercatat.</p>
                @endforelse
            </div>
        </section>

        <div class="xl:col-span-5 space-y-8 min-w-0">
            <section class="rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
                <div class="flex items-center justify-between border-b border-hairline pb-4">
                    <h2 class="font-display text-xl uppercase tracking-[2px] text-ink">Beban Kerja Mekanik</h2>
                    <a href="{{ route('admin.mechanics.index') }}" class="font-mono text-xs uppercase tracking-[2px] text-silver hover:text-ink hover:underline">Kelola</a>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse($mechanics as $mech)
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-9 w-9 shrink-0 overflow-hidden rounded-[2px] border border-hairline bg-canvas/80">
                                    @if($mech->photoUrl())
                                        <img src="{{ $mech->photoUrl() }}" alt="{{ $mech->name }}" class="w-full h-full object-cover object-center block">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center font-mono text-[10px] uppercase text-ink">
                                            {{ mb_substr($mech->name, 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm text-ink truncate">{{ $mech->name }}</p>
                                    <p class="font-mono text-[10px] text-muted truncate">{{ $mech->specialty ?: 'Teknisi' }}</p>
                                </div>
                            </div>
                            <span class="rounded-full border border-dark-red px-2.5 py-0.5 font-mono text-[11px] tabular-nums whitespace-nowrap text-ink">
                                {{ $mech->active_jobs_count }} aktif
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-muted">Belum ada mekanik.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-[2px] border border-hairline workshop-surface-texture p-6 min-w-0">
                <div class="flex items-center justify-between border-b border-hairline pb-4">
                    <h2 class="font-display text-xl uppercase tracking-[2px] text-ink">Peringatan Stok Menipis</h2>
                    <a href="{{ route('admin.products.index', ['stock' => 'low']) }}" class="font-mono text-xs uppercase tracking-[2px] text-silver hover:text-ink hover:underline">Lihat</a>
                </div>
                <div class="mt-4 divide-y divide-hairline">
                    @forelse($lowStockProducts as $item)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-sm text-ink truncate">{{ $item->name }}</p>
                                <p class="font-mono text-[11px] uppercase tracking-wider text-muted">{{ $item->sku }}</p>
                            </div>
                            <span class="rounded-full border border-primary/50 px-2.5 py-0.5 font-mono text-xs tabular-nums whitespace-nowrap text-primary">
                                Sisa {{ $item->stock }} (Min {{ $item->min_stock }})
                            </span>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-muted">Seluruh stok sparepart berada di atas batas minimum.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
