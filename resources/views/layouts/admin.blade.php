<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Staf | ' . config('workshop.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=JetBrains+Mono:wght@400&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="workshop-canvas-texture text-body antialiased">
    @php
        $navItems = [
            ['route' => 'admin.dashboard', 'label' => 'Ringkasan', 'group' => 'Operasional'],
            ['route' => 'admin.transactions.index', 'label' => 'Antrean & Order', 'group' => 'Operasional'],
            ['route' => 'admin.products.index', 'label' => 'Sparepart', 'group' => 'Katalog'],
            ['route' => 'admin.categories.index', 'label' => 'Kategori', 'group' => 'Katalog'],
            ['route' => 'admin.services.index', 'label' => 'Paket Servis', 'group' => 'Katalog'],
            ['route' => 'admin.mechanics.index', 'label' => 'Mekanik', 'group' => 'Bengkel'],
            ['route' => 'admin.reviews.index', 'label' => 'Ulasan', 'group' => 'Bengkel'],
        ];
    @endphp

    <div class="min-h-screen lg:flex">
        <!-- Desktop Sticky Sidebar -->
        <aside
            class="hidden lg:flex lg:w-64 lg:shrink-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto flex-col border-r border-hairline workshop-surface-texture p-6">
            <div>
                <a href="{{ route('home') }}" class="font-display text-sm uppercase tracking-[6px] text-ink block">
                    {{ config('workshop.name') }}
                </a>
                <span
                    class="mt-2 inline-block rounded-full border border-dark-red bg-dark-red/20 px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-[2px] text-ink">
                    Panel {{ strtoupper(auth()->user()->role) }}
                </span>
            </div>

            <nav aria-label="Menu admin" class="mt-8">
                @foreach (['Operasional', 'Katalog', 'Bengkel'] as $group)
                    <div class="{{ $loop->first ? '' : 'border-t border-hairline pt-4' }}">
                        <div
                            class="mt-6 first:mt-0 mb-2 px-3 font-mono text-[10px] uppercase tracking-[0.22em] text-[#D0D2D4]/55 select-none">
                            {{ $group }}
                        </div>
                        <ul class="space-y-1">
                            @foreach ($navItems as $item)
                                @if ($item['group'] === $group)
                                    @php $active = request()->routeIs($item['route']); @endphp
                                    <li>
                                        <a href="{{ route($item['route']) }}"
                                            @if ($active) aria-current="page" @endif
                                            class="min-h-[40px] px-3 flex items-center gap-2.5 rounded-[2px] font-mono text-[13px] uppercase tracking-[0.06em] border-l-2 transition-colors {{ $active ? 'border-[#E60013] bg-[#951C21]/25 text-ink' : 'border-transparent text-muted hover:text-ink hover:bg-surface-elevated/60' }}">
                                            <span>{{ $item['label'] }}</span>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="mt-auto pt-4 border-t border-hairline space-y-1">
                <a href="{{ route('home') }}"
                    class="min-h-[40px] px-3 flex items-center gap-2.5 rounded-[2px] font-mono text-[13px] uppercase tracking-[0.06em] text-silver hover:text-ink hover:bg-surface-elevated/60">
                    Lihat Web Publik
                </a>
                <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                    @csrf
                    <button type="submit"
                        class="w-full min-h-[40px] px-3 flex items-center gap-2.5 rounded-[2px] text-left font-mono text-[13px] uppercase tracking-[0.06em] text-primary hover:text-red hover:bg-surface-elevated/60">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Desktop Topbar -->
            <header
                class="hidden lg:flex h-14 items-center justify-between border-b border-hairline bg-canvas/90 backdrop-blur-md px-10">
                <x-greeting class="font-mono text-[11px] uppercase tracking-[2px] text-silver min-w-0" />
                <span
                    class="rounded-full border border-dark-red bg-dark-red/20 px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-[2px] text-ink whitespace-nowrap shrink-0">
                    Panel {{ strtoupper(auth()->user()->role) }}
                </span>
            </header>

            <!-- Mobile Sticky Topbar -->
            <header
                class="lg:hidden sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-hairline bg-canvas/95 backdrop-blur-md px-4">
                <div class="min-w-0 flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}"
                        class="font-display text-sm uppercase tracking-[5px] text-ink whitespace-nowrap">
                        {{ config('workshop.name') }}
                    </a>
                    <x-greeting class="hidden sm:inline font-mono text-[10px] uppercase tracking-[1.5px] text-silver" />
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span
                        class="rounded-full border border-dark-red bg-dark-red/20 px-2 py-0.5 font-mono text-[10px] uppercase tracking-[1.5px] text-ink whitespace-nowrap">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                    <button id="admin-sidebar-open" type="button" aria-expanded="false"
                        aria-controls="admin-mobile-sidebar" class="btn-pill !px-4 !py-2 !min-h-[40px] !text-[11px]">
                        Menu
                    </button>
                </div>
            </header>

            <!-- Mobile Drawer -->
            <div id="admin-mobile-sidebar" class="hidden fixed inset-0 z-50 bg-black/85 lg:hidden">
                <div
                    class="h-full w-72 workshop-surface-texture border-r border-hairline p-6 flex flex-col overflow-y-auto">
                    <div class="flex items-center justify-between border-b border-hairline pb-4">
                        <span class="font-display text-sm uppercase tracking-[4px] text-ink">Menu Staf</span>
                        <button id="admin-sidebar-close" type="button"
                            class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink px-2 py-2">
                            Tutup
                        </button>
                    </div>
                    <nav aria-label="Menu staf seluler" class="mt-6 flex-1">
                        @foreach (['Operasional', 'Katalog', 'Bengkel'] as $group)
                            <div class="{{ $loop->first ? '' : 'border-t border-hairline pt-4' }}">
                                <div
                                    class="mt-4 first:mt-0 mb-2 px-3 font-mono text-[10px] uppercase tracking-[0.22em] text-[#D0D2D4]/55 select-none">
                                    {{ $group }}
                                </div>
                                <ul class="space-y-1">
                                    @foreach ($navItems as $item)
                                        @if ($item['group'] === $group)
                                            @php $active = request()->routeIs($item['route']); @endphp
                                            <li>
                                                <a href="{{ route($item['route']) }}"
                                                    @if ($active) aria-current="page" @endif
                                                    class="min-h-[40px] px-3 flex items-center gap-2.5 rounded-[2px] font-mono text-[13px] uppercase tracking-[0.06em] border-l-2 {{ $active ? 'border-[#E60013] bg-[#951C21]/25 text-ink' : 'border-transparent text-muted hover:text-ink' }}">
                                                    <span>{{ $item['label'] }}</span>
                                                </a>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </nav>
                    <div class="mt-auto pt-4 border-t border-hairline space-y-1">
                        <a href="{{ route('home') }}"
                            class="min-h-[40px] px-3 flex items-center gap-2.5 rounded-[2px] font-mono text-[13px] uppercase tracking-[0.06em] text-silver hover:text-ink">Lihat
                            Web Publik</a>
                        <form method="POST" action="{{ route('logout') }}" data-turbo="false">
                            @csrf
                            <button type="submit"
                                class="w-full min-h-[40px] px-3 flex items-center gap-2.5 rounded-[2px] text-left font-mono text-[13px] uppercase tracking-[0.06em] text-muted hover:text-ink">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 py-8">
                @if (session('status'))
                    <div role="status"
                        class="mb-6 rounded-[2px] border border-success workshop-surface-texture px-5 py-3 text-sm text-ink">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert"
                        class="mb-6 rounded-[2px] border border-primary workshop-surface-texture px-5 py-4 text-sm text-ink">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
