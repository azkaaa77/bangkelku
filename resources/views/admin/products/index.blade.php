@extends('layouts.admin')

@section('title', 'Kelola Sparepart | '.config('workshop.name'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Inventaris Gudang</p>
            <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">KATALOG SPAREPART</h1>
        </div>
        <button type="button" data-modal-open="create-product-modal" class="btn-pill !text-[11px]">Tambah Sparepart</button>
    </div>

    <!-- Stock Health Visual Header -->
    @php
        $stockTotalSafe = max(1, $totalProducts);
        $healthyPct = (int) round(($healthyStockCount / $stockTotalSafe) * 100);
        $lowPct = (int) round(($lowStockCount / $stockTotalSafe) * 100);
        $outPct = max(0, 100 - $healthyPct - $lowPct);
    @endphp
    <div class="mt-6 rounded-[2px] border border-hairline workshop-surface-texture p-5">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-3">
            <span class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Kesehatan Stok Gudang ({{ $totalProducts }} SKU)</span>
            <div class="flex flex-wrap items-center gap-4 font-mono text-[11px] uppercase tracking-wider tabular-nums">
                <span class="text-success">Aman: {{ $healthyStockCount }}</span>
                <span class="text-silver">Menipis: {{ $lowStockCount }}</span>
                <span class="text-primary">Habis: {{ $outStockCount }}</span>
            </div>
        </div>
        <div class="h-2 w-full bg-canvas/80 border border-hairline flex overflow-hidden">
            @if($healthyStockCount > 0)
                <div class="h-full bg-success" style="width: {{ $healthyPct }}%"></div>
            @endif
            @if($lowStockCount > 0)
                <div class="h-full bg-silver" style="width: {{ $lowPct }}%"></div>
            @endif
            @if($outStockCount > 0)
                <div class="h-full bg-primary" style="width: {{ $outPct }}%"></div>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_auto_auto] gap-4 items-center">
        <div class="relative min-w-0">
            <label for="prod-q" class="sr-only">Cari sparepart</label>
            <input id="prod-q" name="q" type="text" value="{{ $search }}" placeholder="Cari nama, SKU, atau merek..." class="input-box pr-20">
            @if($search !== '')
                <a href="{{ route('admin.products.index', array_filter(['category_id' => $categoryId, 'stock' => $stockFilter])) }}" class="absolute right-3 top-1/2 -translate-y-1/2 font-mono text-[11px] uppercase tracking-wider text-muted hover:text-ink">
                    Hapus
                </a>
            @endif
        </div>

        <select name="category_id" onchange="this.form.submit()" aria-label="Filter kategori" class="input-box min-w-[180px]">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="stock" onchange="this.form.submit()" aria-label="Filter stok" class="input-box min-w-[160px]">
            <option value="">Semua Stok</option>
            <option value="low" @selected($stockFilter === 'low')>Stok Menipis</option>
            <option value="out" @selected($stockFilter === 'out')>Stok Habis</option>
        </select>
    </form>

    <!-- Desktop Table -->
    <div class="mt-8 hidden md:block overflow-x-auto rounded-[2px] border border-hairline workshop-surface-texture">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-hairline bg-dark-red/25 font-mono text-[11px] uppercase tracking-[2px] text-ink">
                    <th class="px-4 py-3.5">Produk</th>
                    <th class="px-4 py-3.5">SKU</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Harga</th>
                    <th class="px-4 py-3.5">Stok</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline text-sm">
                @forelse($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-11 w-14 shrink-0 overflow-hidden rounded-[2px] border border-hairline bg-canvas/80">
                                    @if($product->imageUrl())
                                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center block">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center font-mono text-[9px] text-muted">SKU</div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-ink truncate max-w-[240px]">{{ $product->name }}</p>
                                    <p class="font-mono text-[11px] text-muted">{{ $product->brand ?: '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums whitespace-nowrap text-body">{{ $product->sku }}</td>
                        <td class="px-4 py-3 text-body">{{ $product->category?->name }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums whitespace-nowrap text-ink">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums whitespace-nowrap {{ $product->isLowStock() ? 'text-primary' : 'text-ink' }}">
                            {{ $product->stock }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[11px] uppercase tracking-wider whitespace-nowrap {{ $product->is_active ? 'border-success/50 text-success' : 'border-hairline text-muted' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @php
                                $editPayload = [
                                    'action' => route('admin.products.update', $product),
                                    'category_id' => $product->category_id,
                                    'sku' => $product->sku,
                                    'name' => $product->name,
                                    'brand' => $product->brand,
                                    'description' => $product->description,
                                    'price' => $product->price,
                                    'stock' => $product->stock,
                                    'min_stock' => $product->min_stock,
                                    'is_active' => $product->is_active,
                                    'image_url' => $product->imageUrl(),
                                ];
                            @endphp
                            <button type="button" data-edit-trigger data-edit-modal="edit-product-modal" data-edit-payload='@json($editPayload)' class="font-mono text-xs uppercase tracking-[1.5px] text-silver hover:text-ink hover:underline mr-3">
                                Ubah
                            </button>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Hapus sparepart {{ $product->name }}?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary hover:underline">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-muted">Belum ada sparepart yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card Stack -->
    <div class="mt-6 md:hidden space-y-4">
        @forelse($products as $product)
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-silver">{{ $product->sku }} · {{ $product->category?->name }}</p>
                        <h3 class="mt-1 font-display text-xl uppercase text-ink">{{ $product->name }}</h3>
                    </div>
                    <span class="rounded-full border border-hairline px-2.5 py-0.5 font-mono text-xs tabular-nums whitespace-nowrap {{ $product->isLowStock() ? 'text-primary border-primary/50' : 'text-ink' }}">
                        Stok {{ $product->stock }}
                    </span>
                </div>
                <p class="font-mono text-base tabular-nums whitespace-nowrap text-ink">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <div class="flex items-center gap-4 pt-2 border-t border-hairline">
                    @php
                        $editPayload = [
                            'action' => route('admin.products.update', $product),
                            'category_id' => $product->category_id,
                            'sku' => $product->sku,
                            'name' => $product->name,
                            'brand' => $product->brand,
                            'description' => $product->description,
                            'price' => $product->price,
                            'stock' => $product->stock,
                            'min_stock' => $product->min_stock,
                            'is_active' => $product->is_active,
                            'image_url' => $product->imageUrl(),
                        ];
                    @endphp
                    <button type="button" data-edit-trigger data-edit-modal="edit-product-modal" data-edit-payload='@json($editPayload)' class="font-mono text-xs uppercase tracking-[1.5px] text-silver hover:text-ink">
                        Ubah
                    </button>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="Hapus sparepart {{ $product->name }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 text-sm text-muted">Belum ada sparepart.</div>
        @endforelse
    </div>

    @if($products->hasPages())
        <div class="mt-8">{{ $products->links() }}</div>
    @endif

    <!-- Create Product Modal -->
    <div id="create-product-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="create-prod-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-2xl workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="create-prod-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Tambah Sparepart</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cp_sku" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Kode SKU</label>
                        <input id="cp_sku" name="sku" type="text" required class="input-box mt-1">
                    </div>
                    <div>
                        <label for="cp_cat" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Kategori</label>
                        <select id="cp_cat" name="category_id" required class="input-box mt-1">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="cp_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Sparepart</label>
                        <input id="cp_name" name="name" type="text" required class="input-box mt-1">
                    </div>
                    <div>
                        <label for="cp_brand" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Merek</label>
                        <input id="cp_brand" name="brand" type="text" class="input-box mt-1">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="cp_price" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Harga (Rp)</label>
                        <input id="cp_price" name="price" type="number" min="0" required class="input-box mt-1 tabular-nums">
                    </div>
                    <div>
                        <label for="cp_stock" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Stok Awal</label>
                        <input id="cp_stock" name="stock" type="number" min="0" required value="10" class="input-box mt-1 tabular-nums">
                    </div>
                    <div>
                        <label for="cp_min_stock" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Batas Minimum</label>
                        <input id="cp_min_stock" name="min_stock" type="number" min="0" required value="5" class="input-box mt-1 tabular-nums">
                    </div>
                </div>
                <div>
                    <label for="cp_desc" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Deskripsi</label>
                    <textarea id="cp_desc" name="description" rows="2" class="input-box mt-1"></textarea>
                </div>
                <x-upload-dropzone id="cp_image" name="image" label="Foto Sparepart" />
                <div class="flex items-center gap-3">
                    <input id="cp_active" name="is_active" type="checkbox" value="1" checked class="h-4 w-4 accent-[#e60013]">
                    <label for="cp_active" class="text-sm text-body">Tampilkan di katalog publik</label>
                </div>
                <button type="submit" class="btn-pill w-full">Simpan Sparepart</button>
            </form>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="edit-product-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="edit-prod-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-2xl workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="edit-prod-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Ubah Sparepart</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ep_sku" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Kode SKU</label>
                        <input id="ep_sku" name="sku" type="text" required class="input-box mt-1">
                    </div>
                    <div>
                        <label for="ep_cat" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Kategori</label>
                        <select id="ep_cat" name="category_id" required class="input-box mt-1">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="ep_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Sparepart</label>
                        <input id="ep_name" name="name" type="text" required class="input-box mt-1">
                    </div>
                    <div>
                        <label for="ep_brand" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Merek</label>
                        <input id="ep_brand" name="brand" type="text" class="input-box mt-1">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="ep_price" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Harga (Rp)</label>
                        <input id="ep_price" name="price" type="number" min="0" required class="input-box mt-1 tabular-nums">
                    </div>
                    <div>
                        <label for="ep_stock" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Stok</label>
                        <input id="ep_stock" name="stock" type="number" min="0" required class="input-box mt-1 tabular-nums">
                    </div>
                    <div>
                        <label for="ep_min_stock" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Batas Minimum</label>
                        <input id="ep_min_stock" name="min_stock" type="number" min="0" required class="input-box mt-1 tabular-nums">
                    </div>
                </div>
                <div>
                    <label for="ep_desc" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Deskripsi</label>
                    <textarea id="ep_desc" name="description" rows="2" class="input-box mt-1"></textarea>
                </div>
                <x-upload-dropzone id="ep_image" name="image" removeName="remove_image" label="Foto Sparepart" :isEdit="true" />
                <div class="flex items-center gap-3">
                    <input id="ep_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 accent-[#e60013]">
                    <label for="ep_active" class="text-sm text-body">Tampilkan di katalog publik</label>
                </div>
                <button type="submit" class="btn-pill w-full">Perbarui Sparepart</button>
            </form>
        </div>
    </div>
@endsection
