@extends('layouts.admin')

@section('title', 'Antrean & Order | '.config('workshop.name'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">POS &amp; Servis</p>
            <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">ANTREAN &amp; ORDER</h1>
        </div>
        <button type="button" data-modal-open="create-tx-modal" class="btn-pill !text-[11px]">Buat Order Kasir</button>
    </div>

    <!-- Order Status Pipeline Strip -->
    <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach($statusSummary as $key => $info)
            <a href="{{ route('admin.transactions.index', ['status' => $key, 'q' => $search]) }}" class="rounded-[2px] border p-3.5 transition-colors {{ $status === $key ? 'border-primary bg-dark-red/20' : 'border-hairline workshop-surface-texture hover:border-hairline-strong' }}">
                <p class="font-mono text-[10px] uppercase tracking-wider text-muted truncate">{{ $info['label'] }}</p>
                <p class="mt-1.5 font-mono text-2xl tabular-nums text-ink">{{ $info['count'] }}</p>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.transactions.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_auto] gap-4 items-center">
        <div class="relative min-w-0">
            <label for="tx-q" class="sr-only">Cari invoice, nama pelanggan, atau no HP</label>
            <input id="tx-q" name="q" type="text" value="{{ $search }}" placeholder="Cari kode invoice, nama pelanggan, atau no. WhatsApp..." class="input-box pr-20">
            @if($search !== '')
                <a href="{{ route('admin.transactions.index', array_filter(['status' => $status])) }}" class="absolute right-3 top-1/2 -translate-y-1/2 font-mono text-[11px] uppercase tracking-wider text-muted hover:text-ink">
                    Hapus
                </a>
            @endif
        </div>

        <select name="status" onchange="this.form.submit()" aria-label="Filter status" class="input-box min-w-[200px]">
            <option value="">Semua Status</option>
            @foreach(\App\Models\Transaction::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <div class="mt-8 hidden md:block overflow-x-auto rounded-[2px] border border-hairline workshop-surface-texture">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-hairline bg-dark-red/25 font-mono text-[11px] uppercase tracking-[2px] text-ink">
                    <th class="px-4 py-3.5">Invoice</th>
                    <th class="px-4 py-3.5">Pelanggan</th>
                    <th class="px-4 py-3.5">Mekanik</th>
                    <th class="px-4 py-3.5">Total</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline text-sm">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums whitespace-nowrap text-ink">
                            {{ $tx->invoice_code }}
                            <span class="block text-[10px] text-muted">{{ $tx->created_at->format('d/m H:i') }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-ink">{{ $tx->customer_name }}</p>
                            <p class="font-mono text-[11px] tabular-nums text-muted">{{ $tx->customer_phone }}</p>
                        </td>
                        <td class="px-4 py-3 text-body">{{ $tx->mechanic?->name ?: 'Belum ditugaskan' }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums whitespace-nowrap text-ink">
                            Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                            <span class="block text-[10px] uppercase {{ $tx->payment_status === 'paid' ? 'text-success' : 'text-muted' }}">
                                {{ $tx->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[11px] uppercase tracking-wider whitespace-nowrap {{ in_array($tx->status, ['selesai', 'lunas']) ? 'border-success/50 text-success' : 'border-primary/60 text-ink' }}">
                                {{ $tx->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @php
                                $txPayload = [
                                    'action' => route('admin.transactions.status', $tx),
                                    'status' => $tx->status,
                                    'payment_status' => $tx->payment_status,
                                    'mechanic_id' => $tx->mechanic_id,
                                    'timeline_note' => '',
                                ];
                            @endphp
                            <button type="button" data-edit-trigger data-edit-modal="edit-tx-modal" data-edit-payload='@json($txPayload)' class="font-mono text-xs uppercase tracking-[1.5px] text-silver hover:text-ink hover:underline mr-3">
                                Perbarui
                            </button>
                            @if(in_array($tx->status, ['pending_wa', 'dibatalkan'], true))
                                <form method="POST" action="{{ route('admin.transactions.destroy', $tx) }}" data-confirm="Hapus transaksi {{ $tx->invoice_code }}?" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-muted">Belum ada transaksi sesuai filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 md:hidden space-y-4">
        @forelse($transactions as $tx)
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5 space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-mono text-sm tabular-nums text-ink">{{ $tx->invoice_code }}</p>
                        <p class="text-sm text-body">{{ $tx->customer_name }} · {{ $tx->customer_phone }}</p>
                    </div>
                    <span class="rounded-full border border-primary/50 px-2.5 py-0.5 font-mono text-[11px] uppercase text-ink whitespace-nowrap">{{ $tx->statusLabel() }}</span>
                </div>
                <p class="font-mono text-base tabular-nums text-ink">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</p>
                <div class="flex flex-wrap items-center gap-4 pt-2 border-t border-hairline">
                    @php
                        $txPayload = [
                            'action' => route('admin.transactions.status', $tx),
                            'status' => $tx->status,
                            'payment_status' => $tx->payment_status,
                            'mechanic_id' => $tx->mechanic_id,
                            'timeline_note' => '',
                        ];
                    @endphp
                    <button type="button" data-edit-trigger data-edit-modal="edit-tx-modal" data-edit-payload='@json($txPayload)' class="font-mono text-xs uppercase text-silver hover:text-ink">Perbarui</button>
                    @if(in_array($tx->status, ['pending_wa', 'dibatalkan'], true))
                        <form method="POST" action="{{ route('admin.transactions.destroy', $tx) }}" data-confirm="Hapus transaksi {{ $tx->invoice_code }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-mono text-xs uppercase text-primary">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 text-sm text-muted">Belum ada transaksi.</div>
        @endforelse
    </div>

    @if($transactions->hasPages())
        <div class="mt-8">{{ $transactions->links() }}</div>
    @endif

    <!-- Create Order Modal -->
    <div id="create-tx-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="create-tx-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-xl workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="create-tx-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Buat Order / Antrean Kasir</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.transactions.store') }}" class="mt-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ct_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Pelanggan</label>
                        <input id="ct_name" name="customer_name" type="text" required class="input-box mt-1">
                    </div>
                    <div>
                        <label for="ct_phone" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">No. WhatsApp</label>
                        <input id="ct_phone" name="customer_phone" type="text" required class="input-box mt-1">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_100px] gap-4">
                    <div>
                        <label for="ct_prod" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Sparepart (Opsional)</label>
                        <select id="ct_prod" name="product_id" class="input-box mt-1">
                            <option value="">-- Tanpa Sparepart --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }} (Rp {{ number_format($prod->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="ct_qty" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Qty</label>
                        <input id="ct_qty" name="product_qty" type="number" min="1" value="1" class="input-box mt-1 tabular-nums">
                    </div>
                </div>
                <div>
                    <label for="ct_srv" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Paket Servis (Opsional)</label>
                    <select id="ct_srv" name="service_package_id" class="input-box mt-1">
                        <option value="">-- Tanpa Paket Servis --</option>
                        @foreach($servicePackages as $srv)
                            <option value="{{ $srv->id }}">{{ $srv->name }} (Rp {{ number_format($srv->price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="ct_complaint" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Keluhan / Catatan</label>
                    <textarea id="ct_complaint" name="complaint" rows="2" class="input-box mt-1"></textarea>
                </div>
                <button type="submit" class="btn-pill w-full">Simpan Antrean</button>
            </form>
        </div>
    </div>

    <!-- Update Transaction Modal -->
    <div id="edit-tx-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="edit-tx-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-md workshop-surface-texture rounded-[2px] border border-hairline p-6">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="edit-tx-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Perbarui Status Order</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="et_status" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Status Pengerjaan</label>
                    <select id="et_status" name="status" required class="input-box mt-1">
                        @foreach(\App\Models\Transaction::STATUSES as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="et_payment" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Status Pembayaran</label>
                    <select id="et_payment" name="payment_status" required class="input-box mt-1">
                        <option value="unpaid">Belum Lunas</option>
                        <option value="paid">Lunas</option>
                    </select>
                </div>
                <div>
                    <label for="et_mech" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Mekanik Pelaksana</label>
                    <select id="et_mech" name="mechanic_id" class="input-box mt-1">
                        <option value="">-- Belum Ditugaskan --</option>
                        @foreach($mechanics as $mech)
                            <option value="{{ $mech->id }}">{{ $mech->name }} ({{ $mech->specialty }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="et_note" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Catatan Timeline (Opsional)</label>
                    <textarea id="et_note" name="timeline_note" rows="2" placeholder="Catatan progres pengerjaan untuk halaman lacak..." class="input-box mt-1"></textarea>
                </div>
                <button type="submit" class="btn-pill w-full">Simpan Perubahan</button>
            </form>
        </div>
    </div>
@endsection
