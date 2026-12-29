@extends('layouts.public')

@section('title', $product->name.' | '.config('workshop.name'))

@section('content')
    <section class="pt-10 pb-20 lg:pb-28">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 font-mono text-[11px] uppercase tracking-[2px] text-muted">
                <a href="{{ route('products.index') }}" class="hover:text-ink">Katalog</a>
                <span>/</span>
                @if($product->category)
                    <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-ink">{{ $product->category->name }}</a>
                    <span>/</span>
                @endif
                <span class="text-ink truncate">{{ $product->sku }}</span>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 rounded-[2px] border border-hairline workshop-surface-texture overflow-hidden">
                <div class="md:col-span-6 aspect-square bg-surface-soft border-b md:border-b-0 md:border-r border-hairline overflow-hidden">
                    @if($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" width="800" height="800" class="w-full h-full object-cover object-center block">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center gap-2 p-6 text-center">
                            <span class="font-display text-2xl uppercase tracking-[3px] text-ink">{{ $product->brand ?: config('workshop.name') }}</span>
                            <span class="font-mono text-xs uppercase tracking-[2px] text-muted">{{ $product->sku }}</span>
                        </div>
                    @endif
                </div>

                <div class="md:col-span-6 p-6 sm:p-8 flex flex-col justify-between gap-8 min-w-0">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">
                                {{ $product->category?->name ?? 'Sparepart' }} @if($product->brand) · {{ $product->brand }} @endif
                            </p>
                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[11px] uppercase tracking-wider tabular-nums whitespace-nowrap {{ $product->stock <= 0 ? 'border-primary/60 text-primary' : 'border-hairline text-silver' }}">
                                {{ $product->stock > 0 ? 'Stok '.$product->stock : 'Stok Habis' }}
                            </span>
                        </div>

                        <h1 class="mt-3 font-display text-3xl sm:text-4xl uppercase tracking-[2px] text-ink">
                            {{ $product->name }}
                        </h1>

                        <p class="mt-4 font-mono text-2xl tabular-nums whitespace-nowrap text-ink">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <div class="mt-6 border-t border-hairline pt-6">
                            <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Spesifikasi &amp; Keterangan</p>
                            <p class="mt-2 text-sm sm:text-base text-body leading-relaxed">
                                {{ $product->description ?: 'Suku cadang standar bengkel resmi dengan jaminan keaslian dan ketersediaan stok terverifikasi.' }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <button type="button" data-add-cart data-item-type="product" data-item-id="{{ $product->id }}" @disabled($product->stock <= 0) class="btn-pill w-full">
                            {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                        </button>
                        <a href="{{ route('products.index') }}" class="btn-pill btn-pill-muted w-full">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>

            @if($relatedProducts->isNotEmpty())
                <div class="mt-14">
                    <h2 class="font-display text-2xl uppercase tracking-[2px] text-ink">Sparepart Serupa</h2>
                    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 sm:gap-5">
                        @include('public.partials.product-grid', ['products' => $relatedProducts])
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
