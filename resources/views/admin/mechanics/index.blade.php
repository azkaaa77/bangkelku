@extends('layouts.admin')

@section('title', 'Kelola Mekanik | '.config('workshop.name'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-hairline pb-6">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Tim Bengkel</p>
            <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">DATA MEKANIK</h1>
        </div>
        <button type="button" data-modal-open="create-mechanic-modal" class="btn-pill !text-[11px]">Tambah Mekanik</button>
    </div>

    <!-- Mechanic Avatar Strip & Workload Visual Header -->
    <div class="mt-6 rounded-[2px] border border-hairline workshop-surface-texture p-5">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
            <span class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Tim Aktif: {{ $activeCount }} dari {{ $totalCount }} mekanik</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($mechanics as $mech)
                <div class="flex items-center gap-3 rounded-[2px] border border-hairline bg-canvas/70 p-3 min-w-0">
                    <div class="h-11 w-11 shrink-0 overflow-hidden rounded-[2px] border border-dark-red bg-surface-soft">
                        @if($mech->photoUrl())
                            <img src="{{ $mech->photoUrl() }}" alt="{{ $mech->name }}" class="w-full h-full object-cover object-center block">
                        @else
                            <div class="flex h-full w-full items-center justify-center font-display text-sm uppercase text-ink">
                                {{ mb_substr($mech->name, 0, 2) }}
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-ink truncate">{{ $mech->name }}</p>
                        <p class="font-mono text-[10px] text-silver tabular-nums">{{ $mech->active_jobs_count }} aktif · {{ $mech->completed_jobs_count }} selesai</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-8 hidden md:block overflow-x-auto rounded-[2px] border border-hairline workshop-surface-texture">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-hairline bg-dark-red/25 font-mono text-[11px] uppercase tracking-[2px] text-ink">
                    <th class="px-4 py-3.5">Mekanik</th>
                    <th class="px-4 py-3.5">Spesialisasi</th>
                    <th class="px-4 py-3.5">No. Telepon</th>
                    <th class="px-4 py-3.5">Beban Kerja</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline text-sm">
                @forelse($mechanics as $mechanic)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-10 w-10 shrink-0 overflow-hidden rounded-[2px] border border-hairline bg-canvas/80">
                                    @if($mechanic->photoUrl())
                                        <img src="{{ $mechanic->photoUrl() }}" alt="{{ $mechanic->name }}" class="w-full h-full object-cover object-center block">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center font-mono text-[10px] uppercase text-ink">
                                            {{ mb_substr($mechanic->name, 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <span class="text-ink truncate">{{ $mechanic->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-body">{{ $mechanic->specialty ?: '-' }}</td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-body">{{ $mechanic->phone ?: '-' }}</td>
                        <td class="px-4 py-3 font-mono text-xs tabular-nums text-silver">{{ $mechanic->active_jobs_count }} aktif / {{ $mechanic->completed_jobs_count }} selesai</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full border px-2.5 py-0.5 font-mono text-[11px] uppercase whitespace-nowrap {{ $mechanic->is_active ? 'border-success/50 text-success' : 'border-hairline text-muted' }}">
                                {{ $mechanic->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @php
                                $mechPayload = [
                                    'action' => route('admin.mechanics.update', $mechanic),
                                    'name' => $mechanic->name,
                                    'specialty' => $mechanic->specialty,
                                    'phone' => $mechanic->phone,
                                    'is_active' => $mechanic->is_active,
                                    'photo_url' => $mechanic->photoUrl(),
                                ];
                            @endphp
                            <button type="button" data-edit-trigger data-edit-modal="edit-mechanic-modal" data-edit-payload='@json($mechPayload)' class="font-mono text-xs uppercase tracking-[1.5px] text-silver hover:text-ink hover:underline mr-3">Ubah</button>
                            <form method="POST" action="{{ route('admin.mechanics.destroy', $mechanic) }}" data-confirm="Hapus mekanik {{ $mechanic->name }}?" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-muted">Belum ada data mekanik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 md:hidden space-y-4">
        @foreach($mechanics as $mechanic)
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-5 space-y-2">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 shrink-0 overflow-hidden rounded-[2px] border border-hairline bg-canvas/80">
                        @if($mechanic->photoUrl())
                            <img src="{{ $mechanic->photoUrl() }}" alt="{{ $mechanic->name }}" class="w-full h-full object-cover object-center block">
                        @else
                            <div class="flex h-full w-full items-center justify-center font-mono text-[10px] uppercase text-ink">
                                {{ mb_substr($mechanic->name, 0, 2) }}
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-display text-xl uppercase text-ink truncate">{{ $mechanic->name }}</h3>
                        <p class="text-sm text-muted">{{ $mechanic->specialty ?: '-' }} · {{ $mechanic->phone ?: '-' }}</p>
                    </div>
                </div>
                <div class="flex gap-4 pt-2 border-t border-hairline">
                    @php
                        $mechPayload = [
                            'action' => route('admin.mechanics.update', $mechanic),
                            'name' => $mechanic->name,
                            'specialty' => $mechanic->specialty,
                            'phone' => $mechanic->phone,
                            'is_active' => $mechanic->is_active,
                            'photo_url' => $mechanic->photoUrl(),
                        ];
                    @endphp
                    <button type="button" data-edit-trigger data-edit-modal="edit-mechanic-modal" data-edit-payload='@json($mechPayload)' class="font-mono text-xs uppercase text-silver hover:text-ink">Ubah</button>
                    <form method="POST" action="{{ route('admin.mechanics.destroy', $mechanic) }}" data-confirm="Hapus mekanik {{ $mechanic->name }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-xs uppercase text-primary">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Create Mechanic Modal -->
    <div id="create-mechanic-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="create-mech-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-md workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="create-mech-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Tambah Mekanik</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.mechanics.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="cm_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Mekanik</label>
                    <input id="cm_name" name="name" type="text" required class="input-box mt-1">
                </div>
                <div>
                    <label for="cm_spec" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Spesialisasi</label>
                    <input id="cm_spec" name="specialty" type="text" class="input-box mt-1">
                </div>
                <div>
                    <label for="cm_phone" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">No. Telepon</label>
                    <input id="cm_phone" name="phone" type="text" class="input-box mt-1">
                </div>
                <x-upload-dropzone id="cm_photo" name="photo" label="Foto Profil Mekanik (Opsional)" />
                <div class="flex items-center gap-3">
                    <input id="cm_active" name="is_active" type="checkbox" value="1" checked class="h-4 w-4 accent-[#e60013]">
                    <label for="cm_active" class="text-sm text-body">Aktif bertugas</label>
                </div>
                <button type="submit" class="btn-pill w-full">Simpan Mekanik</button>
            </form>
        </div>
    </div>

    <!-- Edit Mechanic Modal -->
    <div id="edit-mechanic-modal" data-modal aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="edit-mech-title" class="hidden fixed inset-0 z-50 bg-black/85 flex items-end md:items-center justify-center p-0 md:p-6">
        <div class="w-full md:max-w-md workshop-surface-texture rounded-[2px] border border-hairline p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-hairline pb-4">
                <h2 id="edit-mech-title" class="font-display text-xl uppercase tracking-[2px] text-ink">Ubah Mekanik</h2>
                <button type="button" data-modal-close class="font-mono text-xs uppercase tracking-[2px] text-muted hover:text-ink">Tutup</button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="em_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Mekanik</label>
                    <input id="em_name" name="name" type="text" required class="input-box mt-1">
                </div>
                <div>
                    <label for="em_spec" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Spesialisasi</label>
                    <input id="em_spec" name="specialty" type="text" class="input-box mt-1">
                </div>
                <div>
                    <label for="em_phone" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">No. Telepon</label>
                    <input id="em_phone" name="phone" type="text" class="input-box mt-1">
                </div>
                <x-upload-dropzone id="em_photo" name="photo" removeName="remove_photo" label="Foto Profil Mekanik" :isEdit="true" />
                <div class="flex items-center gap-3">
                    <input id="em_active" name="is_active" type="checkbox" value="1" class="h-4 w-4 accent-[#e60013]">
                    <label for="em_active" class="text-sm text-body">Aktif bertugas</label>
                </div>
                <button type="submit" class="btn-pill w-full">Perbarui Mekanik</button>
            </form>
        </div>
    </div>
@endsection
