@extends('layouts.admin')

@section('title', 'Kelola Paket Servis | '.config('workshop.name'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Layanan Bengkel</p>
            <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">PAKET SERVIS</h1>
        </div>
        <button type="button" data-modal-open="create-service-modal" class="btn-pill !text-[11px]">Tambah Paket</button>
    </div>

    <!-- Service Metrics Visual Header -->
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5">
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Paket Aktif</p>
            <p class="mt-2 font-mono text-2xl tabular-nums text-ink">{{ $activePackagesCount }}</p>
        </div>
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5">
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Rata-Rata Durasi</p>
            <p class="mt-2 font-mono text-2xl tabular-nums text-ink">{{ $avgMinutes }} menit</p>
        </div>
        <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5">
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Rata-Rata Tarif</p>
            <p class="mt-2 font-mono text-2xl tabular-nums text-ink">Rp {{ number_format($avgPrice, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-8 hidden md:block overflow-x-auto rounded-[2px] border border-hairline workshop-surface-texture">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-hairline bg-dark-red/25 font-mono text-[11px] uppercase tracking-[2px] text-ink">
                    <th class="px-4 py-3.5">Nama Paket</th>
                    <th class="px-4 py-3.5">Estimasi</th>
                    <th class="px-4 py-3.5">Tarif</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline text-sm">
                @forelse($packages as $pkg)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-10 w-12 shrink-0 overflow-hidden rounded-[2px] border border-hairline bg-canvas/80">
                                    @if($pkg->imageUrl())
                                        <img src="{{ $pkg->imageUrl() }}" alt="{{ $pkg->name }}" class="w-full h-full object-cover object-center block">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center font-mono text-[9px] text-muted">SRV</div>
                                    @endif
                                </div>
                                <span class="text-ink truncate">{{ $pkg->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-body">{{ $pkg->estimated_minutes }} menit</td>
                        <td class="px-4 py-3 font-mono tabular-nums whitespace-nowrap text-ink">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[11px] uppercase whitespace-nowrap {{ $pkg->is_active ? 'border-success/50 text-success' : 'border-hairline text-muted' }}">
                                {{ $pkg->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @php
                                $srvPayload = [
                                    'action' => route('admin.services.update', $pkg),
                                    'name' => $pkg->name,
                                    'description' => $pkg->description,
                                    'price' => $pkg->price,
                                    'estimated_minutes' => $pkg->estimated_minutes,
                                    'is_active' => $pkg->is_active,
                                    'image_url' => $pkg->imageUrl(),
                                ];
                            @endphp
                            <button type="button" data-edit-trigger data-edit-modal="edit-service-modal" data-edit-payload='@json($srvPayload)' class="font-mono text-xs uppercase tracking-[1.5px] text-silver hover:text-ink hover:underline mr-3">
                                Ubah
                            </button>
                            <form method="POST" action="{{ route('admin.services.destroy', $pkg) }}" data-confirm="Hapus paket servis {{ $pkg->name }}?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada paket servis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 md:hidden space-y-4">
        @foreach($packages as $pkg)
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5 space-y-2">
                <h3 class="font-display text-xl uppercase text-ink">{{ $pkg->name }}</h3>
                <p class="font-mono text-sm tabular-nums text-ink">Rp {{ number_format($pkg->price, 0, ',', '.') }} · {{ $pkg->estimated_minutes }} menit</p>
                <div class="flex gap-4 pt-2 border-t border-hairline">
                    @php
                        $srvPayload = [
                            'action' => route('admin.services.update', $pkg),
                            'name' => $pkg->name,
                            'description' => $pkg->description,
                            'price' => $pkg->price,
                            'estimated_minutes' => $pkg->estimated_minutes,
                            'is_active' => $pkg->is_active,
                            'image_url' => $pkg->imageUrl(),
                        ];
                    @endphp
                    <button type="button" data-edit-trigger data-edit-modal="edit-service-modal" data-edit-payload='@json($srvPayload)' class="font-mono text-xs uppercase text-silver hover:text-ink">Ubah</button>
                    <form method="POST" action="{{ route('admin.services.destroy', $pkg) }}" data-confirm="Hapus paket {{ $pkg->name }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-xs uppercase text-primary">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Service Modal -->
    <div id="create-service-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="create-srv-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-lg workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="create-srv-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Tambah Paket Servis</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="cs_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Paket</label>
                    <input id="cs_name" name="name" type="text" required class="input-box mt-1">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="cs_price" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Tarif (Rp)</label>
                        <input id="cs_price" name="price" type="number" min="0" required class="input-box mt-1 tabular-nums">
                    </div>
                    <div>
                        <label for="cs_min" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Estimasi (Menit)</label>
                        <input id="cs_min" name="estimated_minutes" type="number" min="10" value="45" required class="input-box mt-1 tabular-nums">
                    </div>
                </div>
                <div>
                    <label for="cs_desc" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Deskripsi</label>
                    <textarea id="cs_desc" name="description" rows="2" class="input-box mt-1"></textarea>
                </div>
                <x-upload-dropzone id="cs_img" name="image" label="Gambar Paket Servis (Opsional)" />
                <div class="flex items-center gap-3">
                    <input id="cs_active" name="is_active" type="checkbox" value="1" checked class="h-4 w-4 accent-[#e60013]">
                    <label for="cs_active" class="text-sm text-body">Aktif di halaman publik</label>
                </div>
                <button type="submit" class="btn-pill w-full">Simpan Paket</button>
            </form>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div id="edit-service-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="edit-srv-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-lg workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="edit-srv-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Ubah Paket Servis</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="es_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Paket</label>
                    <input id="es_name" name="name" type="text" required class="input-box mt-1">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="es_price" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Tarif (Rp)</label>
                        <input id="es_price" name="price" type="number" min="0" required class="input-box mt-1 tabular-nums">
                    </div>
                    <div>
                        <label for="es_min" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Estimasi (Menit)</label>
                        <input id="es_min" name="estimated_minutes" type="number" min="10" required class="input-box mt-1 tabular-nums">
                    </div>
                </div>
                <div>
                    <label for="es_desc" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Deskripsi</label>
                    <textarea id="es_desc" name="description" rows="2" class="input-box mt-1"></textarea>
                </div>
                <x-upload-dropzone id="es_img" name="image" removeName="remove_image" label="Gambar Paket Servis" :isEdit="true" />
                <div class="flex items-center gap-3">
                    <input id="es_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 accent-[#e60013]">
                    <label for="es_active" class="text-sm text-body">Aktif di halaman publik</label>
                </div>
                <button type="submit" class="btn-pill w-full">Perbarui Paket</button>
            </form>
        </div>
    </div>
@endsection
