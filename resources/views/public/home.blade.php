@extends('layouts.public')

@section('title', config('workshop.name') . ' | Bengkel Motor & Katalog Sparepart')

@section('content')
    <!-- Hero Full-Bleed Behind Sticky Topbar (Upper-Middle Optical Framing) -->
    <section
        class="relative -mt-[var(--nav-h)] pt-[var(--nav-h)] min-h-[100svh] flex items-center bg-cover bg-center bg-no-repeat overflow-hidden">
        <div id="hero-bg-layer" class="absolute inset-0">
            <img src="{{ asset('image/hero.png') }}" alt="Ruang kerja bengkel {{ config('workshop.name') }}"
                fetchpriority="high" width="1600" height="900" class="w-full h-full object-cover object-center block">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0b0b0c]/75 via-[#0b0b0c]/30 to-[#0b0b0c]"></div>
            <div class="absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-[#0b0b0c] via-[#951c21]/25 to-transparent">
            </div>
        </div>

        <div id="hero-content-layer" class="relative z-10 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-16 md:py-20">
            <div class="max-w-3xl">
                {{-- <div
                    class="inline-flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-dark-red pb-2 mb-6 max-w-full">
                    <span class="font-destrier text-lg sm:text-xl text-ink">Atelier Destrier</span>
                    <span class="h-3 w-px bg-hairline"></span>
                    <x-greeting guestFallback="Bandung Engineering Workshop"
                        class="font-mono text-[11px] uppercase tracking-[2.5px] text-silver mt-1" />
                </div> --}}
                <div
                    class="inline-flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-dark-red pb-2 mb-6 max-w-full">
                    {{-- <span class="font-destrier text-lg sm:text-xl text-ink">Atelier Destrier</span>
                    <span class="h-3 w-px bg-hairline"></span> --}}
                    <x-greeting guestFallback="Bandung Engineering Workshop"
                        class="font-mono text-[18px] uppercase tracking-[2.5px] text-silver" />
                </div>
                <h1
                    class="font-display text-4xl sm:text-5xl lg:text-[64px] uppercase leading-[1.06] tracking-[3px] lg:tracking-[4px] text-ink">
                    PERAWATAN PRESISI &amp; SPAREPART MOTOR
                </h1>
                <p class="mt-5 max-w-xl text-base sm:text-lg text-body leading-relaxed">
                    Pesan suku cadang orisinal, jadwalkan servis berkala, dan pantau progres pengerjaan unit Anda melalui
                    kode invoice tanpa antre di lokasi.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ route('products.index') }}" class="btn-pill">Lihat Katalog</a>
                    <a href="#paket-servis" class="btn-pill btn-pill-muted">Booking Servis</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Editorial Quote Lockup -->
    <section class="border-t border-hairline py-14 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 border-l-2 border-dark-red pl-6">
                <div>
                    <p class="font-destrier text-2xl sm:text-3xl text-ink">
                        If comparable it is no longer ATELIER.
                    </p>
                    <p class="mt-2 font-mono text-[11px] uppercase tracking-[2px] text-silver">
                        Standar mekanik presisi dan transparansi suku cadang orisinal
                    </p>
                </div>
                <svg aria-hidden="true" viewBox="0 0 180 36" class="h-8 w-auto text-ink shrink-0" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <rect x="0.5" y="0.5" width="179" height="35" stroke="#951C21" />
                    <line x1="14" y1="18" x2="36" y2="18" stroke="#E60013" stroke-width="1.5" />
                    <text x="46" y="22" fill="#FFFFFF" font-family="Saira Condensed, sans-serif" font-size="14"
                        letter-spacing="4">ATELIER</text>
                </svg>
            </div>
        </div>
    </section>

    <!-- Profil Bengkel -->
    <section class="workshop-band-fade border-t border-hairline py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 items-start">
                <div class="lg:col-span-5 reveal-block min-w-0">
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Standar Operasional</p>
                    <h2 class="mt-3 font-display text-3xl sm:text-4xl uppercase tracking-[2px] text-ink">
                        TRANSPARANSI DARI MEJA KASIR HINGGA BENGKEL
                    </h2>
                </div>
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6 reveal-block min-w-0">
                    <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6">
                        <h3 class="font-display text-lg uppercase tracking-[1.5px] text-ink">Suku Cadang Terverifikasi</h3>
                        <p class="mt-2 text-sm text-body leading-relaxed">
                            Stok sparepart tercatat secara real-time di sistem kasir dan gudang, lengkap dengan kode SKU dan
                            harga tetap.
                        </p>
                    </div>
                    <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6">
                        <h3 class="font-display text-lg uppercase tracking-[1.5px] text-ink">Pelacakan Kode Invoice</h3>
                        <p class="mt-2 text-sm text-body leading-relaxed">
                            Setiap order menghasilkan kode invoice unik untuk memantau status antrean, mekanik pelaksana,
                            dan rincian biaya.
                        </p>
                    </div>
                    <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6">
                        <h3 class="font-display text-lg uppercase tracking-[1.5px] text-ink">Konfirmasi Cepat WhatsApp</h3>
                        <p class="mt-2 text-sm text-body leading-relaxed">
                            Ringkasan sparepart, paket servis, dan keluhan unit langsung tersusun rapi menuju WhatsApp
                            service advisor.
                        </p>
                    </div>
                    <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6">
                        <h3 class="font-display text-lg uppercase tracking-[1.5px] text-ink">Jam Layanan Terjadwal</h3>
                        <p class="mt-2 text-sm text-body leading-relaxed">
                            Buka {{ config('workshop.hours') }} di {{ config('workshop.address') }}.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cuplikan Katalog Sparepart -->
    <section class="border-t border-hairline py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Katalog Pilihan</p>
                    <h2 class="mt-2 font-display text-3xl sm:text-4xl uppercase tracking-[2px] text-ink">
                        SPAREPART TERSEDIA
                    </h2>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" data-carousel-target="featured-products-track" data-carousel-dir="prev"
                        aria-label="Geser produk sebelumnya" class="btn-icon-circle hidden sm:inline-flex">
                        <span aria-hidden="true" class="font-mono text-xs">&lt;</span>
                    </button>
                    <button type="button" data-carousel-target="featured-products-track" data-carousel-dir="next"
                        aria-label="Geser produk berikutnya" class="btn-icon-circle hidden sm:inline-flex">
                        <span aria-hidden="true" class="font-mono text-xs">&gt;</span>
                    </button>
                    <a href="{{ route('products.index') }}" class="btn-pill !text-[11px] !px-5">Semua Produk</a>
                </div>
            </div>

            <div id="featured-products-track" class="scroll-snap-row mt-10">
                @forelse($featuredProducts as $product)
                    <article
                        class="scroll-snap-item w-[280px] sm:w-[320px] card-hover-lift flex flex-col rounded-[2px] overflow-hidden border border-hairline workshop-surface-texture">
                        <div class="aspect-[4/3] w-full overflow-hidden bg-surface-soft border-b border-hairline">
                            @if ($product->imageUrl())
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy"
                                    width="600" height="450" class="w-full h-full object-cover object-center block">
                            @else
                                <div
                                    class="flex h-full w-full flex-col items-center justify-center gap-1 px-4 text-center workshop-surface-texture">
                                    <span
                                        class="font-display text-sm uppercase tracking-[3px] text-ink">{{ $product->brand ?: config('workshop.name') }}</span>
                                    <span
                                        class="font-mono text-[11px] uppercase tracking-[2px] text-muted">{{ $product->sku }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-6 gap-5 min-w-0">
                            <div class="min-w-0">
                                <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver truncate">
                                    {{ $product->category?->name }}</p>
                                <h3 class="mt-2 font-display text-xl uppercase tracking-[1.5px] text-ink">
                                    <a href="{{ route('products.detail', $product->slug) }}"
                                        class="hover:text-primary transition-colors">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                                <p class="mt-3 font-mono text-base tabular-nums whitespace-nowrap text-ink">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <button type="button" data-add-cart data-item-type="product"
                                data-item-id="{{ $product->id }}" @disabled($product->stock <= 0)
                                class="btn-pill w-full !text-[11px]">
                                {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                            </button>
                        </div>
                    </article>
                @empty
                    <div
                        class="w-full rounded-[2px] border border-hairline workshop-surface-texture p-8 text-sm text-muted">
                        Belum ada sparepart aktif di katalog.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Paket Servis -->
    <section id="paket-servis" class="border-t border-hairline workshop-band-fade py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Layanan Bengkel</p>
                <h2 class="mt-2 font-display text-3xl sm:text-4xl uppercase tracking-[2px] text-ink">
                    PAKET SERVIS BERKALA
                </h2>
            </div>

            <div class="mt-10 space-y-4">
                @forelse($servicePackages as $package)
                    <div
                        class="rounded-[2px] border border-hairline workshop-surface-texture p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="min-w-0 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="font-display text-2xl uppercase tracking-[1.5px] text-ink">{{ $package->name }}
                                </h3>
                                <span
                                    class="rounded-full border border-hairline bg-canvas/70 px-3 py-1 font-mono text-[11px] uppercase tracking-[2px] text-silver tabular-nums whitespace-nowrap">
                                    Estimasi {{ $package->estimated_minutes }} menit
                                </span>
                            </div>
                            @if ($package->description)
                                <p class="mt-2 text-sm text-body leading-relaxed">{{ $package->description }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between md:justify-end gap-6 shrink-0">
                            <span class="font-mono text-lg tabular-nums whitespace-nowrap text-ink">
                                Rp {{ number_format($package->price, 0, ',', '.') }}
                            </span>
                            <button type="button" data-add-cart data-item-type="service"
                                data-item-id="{{ $package->id }}" class="btn-pill !text-[11px] !px-6">
                                Booking
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[2px] border border-hairline workshop-surface-texture p-8 text-sm text-muted">Paket
                        servis belum tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Ulasan Pelanggan -->
    <section id="ulasan" class="border-t border-hairline py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Ulasan Pelanggan Terdaftar</p>
                    <h2 class="mt-2 font-display text-3xl sm:text-4xl uppercase tracking-[2px] text-ink">
                        CATATAN PENGALAMAN SERVIS
                    </h2>
                </div>
                @auth
                    <button type="button" data-modal-open="review-modal" class="btn-pill !text-[11px] !px-6">Tulis
                        Ulasan</button>
                @else
                    <a href="{{ route('login') }}" class="btn-pill btn-pill-muted !text-[11px] !px-6">Masuk untuk Menulis
                        Ulasan</a>
                @endauth
            </div>

            <div class="scroll-snap-row mt-10">
                @forelse($reviews as $review)
                    <article
                        class="scroll-snap-item w-[300px] sm:w-[360px] rounded-[2px] border border-hairline workshop-surface-texture p-6 flex flex-col justify-between gap-6">
                        <div>
                            <span
                                class="inline-block rounded-full border border-dark-red bg-canvas/70 px-3 py-1 font-mono text-[11px] uppercase tracking-[2px] text-ink tabular-nums whitespace-nowrap">
                                Rating {{ $review->rating }}/5
                            </span>
                            <p class="mt-4 text-base text-body leading-relaxed">"{{ $review->comment }}"</p>
                        </div>
                        <div class="border-t border-hairline pt-4">
                            <p class="font-display text-base uppercase tracking-[1px] text-ink">
                                {{ $review->user?->name ?? 'Pelanggan' }}</p>
                            <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">
                                Pelanggan Terdaftar · {{ $review->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div
                        class="w-full rounded-[2px] border border-hairline workshop-surface-texture p-8 text-sm text-muted">
                        Belum ada ulasan yang dipublikasikan. Jadilah pelanggan pertama yang membagikan pengalaman servis
                        Anda.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @auth
        <div id="review-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true"
            aria-labelledby="review-modal-title"
            class="hidden fixed inset-0 z-50 bg-black/85 flex items-start sm:items-center justify-center p-4 overflow-y-auto">
            <div
                class="w-full max-w-lg max-h-[100dvh] overflow-y-auto my-auto workshop-surface-texture rounded-[2px] border border-hairline p-6">
                <div class="flex items-center justify-between border-b border-hairline pb-4">
                    <h3 id="review-modal-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Tulis Ulasan
                    </h3>
                    <button type="button" data-modal-close
                        class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
                </div>
                <form id="review-submit-form" method="POST" action="{{ route('reviews.store') }}" class="mt-5 space-y-5">
                    @csrf
                    <div id="review-form-feedback" role="alert"
                        class="hidden rounded-[2px] border border-primary bg-canvas/80 px-4 py-3 text-xs text-ink"></div>
                    <div>
                        <label for="rev_rating"
                            class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Penilaian</label>
                        <select id="rev_rating" name="rating" class="input-box mt-2">
                            <option value="5">5 - Sangat Memuaskan</option>
                            <option value="4">4 - Baik</option>
                            <option value="3">3 - Cukup</option>
                            <option value="2">2 - Kurang</option>
                            <option value="1">1 - Perlu Perbaikan</option>
                        </select>
                    </div>
                    <div>
                        <label for="rev_comment"
                            class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Ulasan Anda</label>
                        <textarea id="rev_comment" name="comment" rows="4" required minlength="10"
                            placeholder="Ceritakan pengalaman servis atau kualitas sparepart yang Anda pesan..." class="input-box mt-2"></textarea>
                    </div>
                    <button type="submit" class="btn-pill w-full">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    @endauth
@endsection
