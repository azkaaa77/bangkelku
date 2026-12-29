@extends('layouts.public')

@section('title', 'Katalog Sparepart | '.config('workshop.name'))

@section('content')
    <section class="pt-10 pb-20 lg:pb-28">
        <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-hairline pb-6">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Katalog Suku Cadang</p>
                    <h1 class="mt-2 font-display text-3xl sm:text-5xl uppercase tracking-[2px] text-ink">
                        SPAREPART MOTOR
                    </h1>
                </div>
                <p class="font-mono text-xs uppercase tracking-[2px] text-muted tabular-nums whitespace-nowrap">
                    Menampilkan <span id="catalog-total-count">{{ $products->total() }}</span> produk
                </p>
            </div>

            <form id="catalog-filter-form" method="GET" action="{{ route('products.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_auto] gap-3 items-center">
                <div class="relative min-w-0">
                    <label for="catalog-q" class="sr-only">Cari sparepart, SKU, atau merek</label>
                    <input id="catalog-q" name="q" type="text" value="{{ $search }}" placeholder="Cari nama sparepart, SKU, atau merek..." class="input-box pr-16">
                    <button id="catalog-clear-btn" type="button" class="{{ $search === '' ? 'hidden' : '' }} absolute right-2 top-1/2 -translate-y-1/2 font-mono text-[11px] uppercase tracking-wider text-muted hover:text-ink px-2 py-1">
                        Hapus
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-2.5 md:flex md:items-center md:gap-3 min-w-0">
                    <div class="min-w-0">
                        <label for="catalog-category" class="sr-only">Filter kategori</label>
                        <select id="catalog-category" name="category" class="input-box w-full md:min-w-[190px] text-xs sm:text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="min-w-0">
                        <label for="catalog-sort" class="sr-only">Urutkan produk</label>
                        <select id="catalog-sort" name="sort" class="input-box w-full md:min-w-[170px] text-xs sm:text-sm">
                            <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                            <option value="name_asc" @selected($sort === 'name_asc')>Nama A - Z</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div id="catalog-grid-container" class="mx-auto max-w-7xl mt-8 grid grid-cols-2 gap-3 px-3 sm:grid-cols-3 lg:grid-cols-4 sm:gap-5 sm:px-6 lg:px-8 transition-opacity duration-200">
            @include('public.partials.product-grid', ['products' => $products])
        </div>

        @if($products->hasPages())
            <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8 mt-12 border-t border-hairline pt-6">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
