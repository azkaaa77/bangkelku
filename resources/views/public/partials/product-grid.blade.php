@if ($products->isEmpty())
    <div class="col-span-full rounded-[2px] border border-hairline workshop-surface-texture p-10 text-center">
        <p class="font-display text-2xl uppercase tracking-[2px] text-ink">Sparepart Tidak Ditemukan</p>
        <p class="mt-2 text-sm text-muted">Ubah kata kunci pencarian atau pilih kategori lain.</p>
    </div>
@else
    @foreach ($products as $product)
        <article
            class="card-hover-lift flex flex-col rounded-[2px] overflow-hidden border border-hairline workshop-surface-texture min-w-0">
            <a href="{{ route('products.detail', $product->slug) }}" class="flex flex-1 flex-col min-w-0 group">
                <div class="relative aspect-square w-full overflow-hidden bg-surface-soft border-b border-hairline">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" width="600"
                            height="600" class="w-full h-full object-cover object-center block">
                    @else
                        <div
                            class="flex h-full w-full flex-col items-center justify-center gap-1 px-3 text-center workshop-surface-texture">
                            <span
                                class="font-display text-sm uppercase tracking-[2px] text-ink truncate max-w-full">{{ $product->brand ?: config('workshop.name') }}</span>
                            <span
                                class="font-mono text-[10px] uppercase tracking-[1.5px] text-muted truncate max-w-full">{{ $product->sku }}</span>
                        </div>
                    @endif
                    <span
                        class="absolute top-2 right-2 rounded-[2px] border px-2 py-0.5 font-mono text-[10px] uppercase tracking-wider tabular-nums whitespace-nowrap bg-canvas/90 {{ $product->stock <= 0 ? 'border-primary text-primary' : 'border-hairline text-silver' }}">
                        {{ $product->stock > 0 ? 'Stok ' . $product->stock : 'Habis' }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col justify-between p-3 sm:p-4 gap-2 min-w-0">
                    <div class="min-w-0">
                        <p class="font-mono text-[10px] uppercase tracking-[1.5px] text-silver truncate">
                            {{ $product->brand ?: $product->category?->name ?? 'Sparepart' }}
                        </p>
                        <h3
                            class="mt-1 font-display text-base sm:text-lg leading-snug text-ink group-hover:text-primary transition-colors line-clamp-2">
                            {{ $product->name }}
                        </h3>
                    </div>
                    <p class="font-mono text-sm sm:text-base tabular-nums whitespace-nowrap text-ink">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>
            </a>

            {{-- <div class="px-3 pb-3 sm:px-4 sm:pb-4">
                <button type="button" onclick="event.stopPropagation()" data-add-cart data-item-type="product"
                    data-item-id="{{ $product->id }}" @disabled($product->stock <= 0)
                    class="btn-pill w-full !h-9 !min-h-[36px] !py-1.5 !px-3 !text-[11px]">
                    {{ $product->stock > 0 ? 'Tambah' : 'Habis' }}
                </button>
            </div> --}}

            <div class="px-3 pb-3 sm:px-4 sm:pb-4">
                <button type="button" data-add-cart data-item-type="product" data-item-id="{{ $product->id }}"
                    @disabled($product->stock <= 0) class="btn-pill w-full !h-9 !min-h-[36px] !py-1.5 !px-3 !text-[11px]">
                    {{ $product->stock > 0 ? 'Tambah' : 'Habis' }}
                </button>
            </div>
        </article>
    @endforeach
@endif
