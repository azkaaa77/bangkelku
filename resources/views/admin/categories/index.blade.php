@extends('layouts.admin')

@section('title', 'Kelola Kategori | '.config('workshop.name'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Pengelompokan Katalog</p>
            <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">KATEGORI SPAREPART</h1>
        </div>
        <button type="button" data-modal-open="create-category-modal" class="btn-pill !text-[11px]">Tambah Kategori</button>
    </div>

    <!-- Category Distribution Visual Header -->
    @php $catTotalSafe = max(1, $totalProducts); @endphp
    <div class="mt-6 rounded-[2px] border border-hairline workshop-surface-texture p-5">
        <div class="flex items-center justify-between mb-4">
            <span class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Distribusi Produk per Kategori</span>
            <span class="font-mono text-xs tabular-nums text-ink">{{ $totalProducts }} total SKU</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($categories as $cat)
                @php $pct = (int) round(($cat->products_count / $catTotalSafe) * 100); @endphp
                <div class="border border-hairline bg-canvas/70 p-3 rounded-[2px]">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="text-ink truncate">{{ $cat->name }}</span>
                        <span class="font-mono tabular-nums text-silver">{{ $cat->products_count }}</span>
                    </div>
                    <div class="mt-2 h-1.5 w-full bg-surface-soft overflow-hidden">
                        <div class="h-full bg-primary" style="width: {{ max(4, $pct) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-8 hidden md:block overflow-x-auto rounded-[2px] border border-hairline workshop-surface-texture">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-hairline bg-dark-red/25 font-mono text-[11px] uppercase tracking-[2px] text-ink">
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Slug</th>
                    <th class="px-4 py-3.5">Jumlah Produk</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline text-sm">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-10 w-12 shrink-0 overflow-hidden rounded-[2px] border border-hairline bg-canvas/80">
                                    @if($category->imageUrl())
                                        <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" class="w-full h-full object-cover object-center block">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center font-mono text-[9px] text-muted">KAT</div>
                                    @endif
                                </div>
                                <span class="text-ink truncate">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $category->slug }}</td>
                        <td class="px-4 py-3 font-mono tabular-nums text-body">{{ $category->products_count }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @php
                                $catPayload = [
                                    'action' => route('admin.categories.update', $category),
                                    'name' => $category->name,
                                    'description' => $category->description,
                                    'image_url' => $category->imageUrl(),
                                ];
                            @endphp
                            <button type="button" data-edit-trigger data-edit-modal="edit-category-modal" data-edit-payload='@json($catPayload)' class="font-mono text-xs uppercase tracking-[1.5px] text-silver hover:text-ink hover:underline mr-3">
                                Ubah
                            </button>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 md:hidden space-y-4">
        @foreach($categories as $category)
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5 space-y-2">
                <h3 class="font-display text-xl uppercase text-ink">{{ $category->name }}</h3>
                <p class="font-mono text-xs text-muted tabular-nums">{{ $category->products_count }} produk</p>
                <div class="flex gap-4 pt-2 border-t border-hairline">
                    @php
                        $catPayload = [
                            'action' => route('admin.categories.update', $category),
                            'name' => $category->name,
                            'description' => $category->description,
                            'image_url' => $category->imageUrl(),
                        ];
                    @endphp
                    <button type="button" data-edit-trigger data-edit-modal="edit-category-modal" data-edit-payload='@json($catPayload)' class="font-mono text-xs uppercase text-silver hover:text-ink">Ubah</button>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-xs uppercase text-primary">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Category Modal -->
    <div id="create-category-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="create-cat-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-md workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="create-cat-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Tambah Kategori</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="cc_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Kategori</label>
                    <input id="cc_name" name="name" type="text" required class="input-box mt-1">
                </div>
                <div>
                    <label for="cc_desc" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Deskripsi</label>
                    <textarea id="cc_desc" name="description" rows="2" class="input-box mt-1"></textarea>
                </div>
                <x-upload-dropzone id="cc_image" name="image" label="Gambar Kategori (Opsional)" />
                <button type="submit" class="btn-pill w-full">Simpan Kategori</button>
            </form>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div id="edit-category-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="edit-cat-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-md workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="edit-cat-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Ubah Kategori</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="ec_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Kategori</label>
                    <input id="ec_name" name="name" type="text" required class="input-box mt-1">
                </div>
                <div>
                    <label for="ec_desc" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Deskripsi</label>
                    <textarea id="ec_desc" name="description" rows="2" class="input-box mt-1"></textarea>
                </div>
                <x-upload-dropzone id="ec_image" name="image" removeName="remove_image" label="Gambar Kategori" :isEdit="true" />
                <button type="submit" class="btn-pill w-full">Perbarui Kategori</button>
            </form>
        </div>
    </div>
@endsection
