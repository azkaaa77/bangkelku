<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('workshop.name') . ' | Bengkel Motor & Katalog Sparepart')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=JetBrains+Mono:wght@400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="workshop-canvas-texture text-body antialiased pb-20 md:pb-0">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-[2px] focus:bg-surface-card focus:px-4 focus:py-2 focus:text-ink focus:border focus:border-primary">
        Lewati ke konten utama
    </a>

    <header id="site-header" class="sticky top-0 z-40 h-16 transition-all duration-200">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6 min-w-0">
                <a href="{{ route('home') }}"
                    class="font-display text-sm uppercase tracking-[6px] text-ink whitespace-nowrap">
                    {{ config('workshop.name') }}
                </a>
                <span class="h-3 w-px bg-silver"></span>
                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}"
                        class="font-mono text-xs uppercase tracking-[2px] py-1 {{ request()->routeIs('home') ? 'text-ink border-b border-primary' : 'text-muted hover:text-ink' }}">
                        Beranda
                    </a>
                    <a href="{{ route('products.index') }}"
                        class="font-mono text-xs uppercase tracking-[2px] py-1 {{ request()->routeIs('products.*') ? 'text-ink border-b border-primary' : 'text-muted hover:text-ink' }}">
                        Katalog
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}"
                            class="font-mono text-xs uppercase tracking-[2px] py-1 {{ request()->routeIs('orders.index') ? 'text-ink border-b border-primary' : 'text-muted hover:text-ink' }}">
                            Pesanan Saya
                        </a>
                        @if (auth()->user()->isStaff())
                            <a href="{{ route('admin.dashboard') }}"
                                class="font-mono text-xs uppercase tracking-[2px] text-primary hover:text-ink py-1">
                                Panel Staf
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <span
                        class="hidden lg:inline font-mono text-[11px] uppercase tracking-[2px] text-muted truncate max-w-[160px]">
                        {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" data-turbo="false" class="hidden md:inline">
                        @csrf
                        <button type="submit"
                            class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink px-2 py-2">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="hidden md:inline-flex font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink px-2 py-2">
                        Masuk
                    </a>
                @endauth

                <a href="{{ route('cart.page') }}" aria-label="Buka keranjang belanja"
                    class="btn-pill !px-4 !py-2 !min-h-[40px] !text-[11px]">
                    <span>Keranjang</span>
                    <span data-cart-badge
                        class="hidden rounded-full bg-canvas/85 font-mono text-[11px] tabular-nums px-2 py-0.5 text-ink">0</span>
                </a>
            </div>
        </div>
    </header>

    <main id="main-content" class="min-w-0">
        @yield('content')
    </main>

    <footer class="border-t border-hairline workshop-surface-texture py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <div class="min-w-0">
                    <p class="font-display text-sm uppercase tracking-[6px] text-ink">{{ config('workshop.name') }}</p>
                    <p class="mt-4 text-sm text-body leading-relaxed">
                        Bengkel motor presisi dengan katalog sparepart transparan, pencatatan servis terstruktur, dan
                        pelacakan status berbasis kode invoice.
                    </p>
                </div>

                <div class="min-w-0">
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Lokasi &amp; Jam Operasional
                    </p>
                    <p class="mt-4 text-sm text-ink">{{ config('workshop.address') }}</p>
                    <p class="mt-1 text-sm text-muted">{{ config('workshop.hours') }}</p>
                    <p class="mt-2 font-mono text-xs tabular-nums text-body">{{ config('workshop.phone') }}</p>
                </div>

                <div class="min-w-0">
                    <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Tautan Cepat</p>
                    <ul class="mt-4 space-y-2 text-sm">
                        <li><a href="{{ route('products.index') }}"
                                class="text-silver hover:text-ink hover:underline">Katalog Sparepart</a></li>
                        <li><a href="{{ route('home') }}#paket-servis"
                                class="text-silver hover:text-ink hover:underline">Paket Servis</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}"
                                    class="text-silver hover:text-ink hover:underline">Pesanan Saya</a></li>
                        @endauth
                        @guest
                            <li><a href="{{ route('login') }}" class="text-silver hover:text-ink hover:underline">Masuk
                                    Akun Pelanggan</a></li>
                        @endguest
                    </ul>
                </div>
            </div>

            <div
                class="mt-12 border-t border-hairline pt-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <p class="text-xs text-muted">{{ config('workshop.name') }}. Seluruh hak cipta dilindungi.</p>
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">{{ config('workshop.email') }}</p>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation -->
    <nav aria-label="Navigasi seluler"
        class="md:hidden fixed bottom-0 inset-x-0 z-40 border-t border-hairline bg-canvas/95 backdrop-blur-md pb-[env(safe-area-inset-bottom)]">
        <div class="grid grid-cols-4 h-16">
            <a href="{{ route('home') }}"
                class="flex flex-col items-center justify-center gap-1 font-mono text-[10px] uppercase tracking-wider {{ request()->routeIs('home') ? 'text-ink border-t-2 border-primary' : 'text-muted' }}">
                <span>Beranda</span>
            </a>
            <a href="{{ route('products.index') }}"
                class="flex flex-col items-center justify-center gap-1 font-mono text-[10px] uppercase tracking-wider {{ request()->routeIs('products.*') ? 'text-ink border-t-2 border-primary' : 'text-muted' }}">
                <span>Katalog</span>
            </a>
            <a href="{{ route('cart.page') }}"
                class="flex flex-col items-center justify-center gap-1 font-mono text-[10px] uppercase tracking-wider {{ request()->routeIs('cart.page') ? 'text-ink border-t-2 border-primary' : 'text-muted' }}">
                <span>Keranjang</span>
            </a>
            @auth
                <a href="{{ auth()->user()->isStaff() ? route('admin.dashboard') : route('orders.index') }}"
                    class="flex flex-col items-center justify-center gap-1 font-mono text-[10px] uppercase tracking-wider {{ request()->routeIs('orders.index') ? 'text-ink border-t-2 border-primary' : 'text-primary' }}">
                    <span>{{ auth()->user()->isStaff() ? 'Staf' : 'Pesanan' }}</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="flex flex-col items-center justify-center gap-1 font-mono text-[10px] uppercase tracking-wider text-muted">
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </nav>

    <!-- Product Quick View Modal -->
    <div id="product-detail-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true"
        aria-labelledby="pd-name"
        class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div
            class="w-full md:max-w-2xl workshop-surface-texture rounded-[2px] border border-hairline overflow-hidden max-h-[90vh] overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="aspect-[4/3] md:aspect-auto bg-surface-soft relative overflow-hidden">
                    <img id="pd-image" src="" alt=""
                        class="hidden w-full h-full object-cover object-center block">
                    <div id="pd-image-fallback"
                        class="flex h-full min-h-[220px] items-center justify-center border-b md:border-b-0 md:border-r border-hairline font-mono text-xs uppercase tracking-[2px] text-muted">
                        Foto Sparepart
                    </div>
                </div>
                <div class="p-6 flex flex-col justify-between gap-6">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <p id="pd-meta" class="font-mono text-[11px] uppercase tracking-[2px] text-silver"></p>
                            <button type="button" data-modal-close aria-label="Tutup detail produk"
                                class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">
                                Tutup
                            </button>
                        </div>
                        <h3 id="pd-name" class="mt-2 font-display text-2xl uppercase tracking-[1.5px] text-ink">
                        </h3>
                        <p id="pd-price" class="mt-3 font-mono text-lg tabular-nums whitespace-nowrap text-ink"></p>
                        <p id="pd-stock" class="mt-1 font-mono text-xs tabular-nums text-muted"></p>
                        <p id="pd-desc" class="mt-4 text-sm text-body leading-relaxed"></p>
                    </div>
                    <button id="pd-add-btn" type="button" data-add-cart data-item-type="product" data-item-id=""
                        class="btn-pill w-full">
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="toast-host" aria-live="polite"
        class="pointer-events-none fixed bottom-20 md:bottom-6 right-4 left-4 md:left-auto md:w-96 z-50 flex flex-col gap-2">
    </div>
</body>

</html>
