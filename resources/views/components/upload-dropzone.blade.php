@props([
    'id',
    'name' => 'image',
    'label' => 'Unggah Gambar',
    'removeName' => 'remove_image',
    'isEdit' => false,
    'hint' => 'JPG, PNG, WEBP · Maks 2MB',
])

<div data-dropzone class="space-y-3">
    <label for="{{ $id }}" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">
        {{ $label }}
    </label>

    @if($isEdit)
        <div data-current-image-wrap class="hidden rounded-[2px] border border-hairline bg-canvas/80 p-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <img data-current-image src="" alt="Gambar saat ini" class="h-14 w-20 rounded-[2px] object-cover object-center border border-hairline shrink-0">
                <div class="min-w-0">
                    <span class="inline-block rounded-full border border-dark-red px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-[1.5px] text-ink">
                        Gambar Saat Ini
                    </span>
                </div>
            </div>
            <label class="flex items-center gap-2 font-mono text-[11px] uppercase tracking-wider text-primary cursor-pointer shrink-0">
                <input type="checkbox" name="{{ $removeName }}" value="1" data-dropzone-remove class="h-4 w-4 accent-[#e60013]">
                <span>Hapus</span>
            </label>
        </div>
    @endif

    <div data-dropzone-area tabindex="0" role="button" aria-label="{{ $label }}" class="group relative rounded-[2px] border border-dashed border-hairline-strong bg-canvas/70 hover:border-primary focus-visible:border-primary transition-colors p-5 text-center">
        <input id="{{ $id }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp" data-dropzone-input class="sr-only">

        <div data-dropzone-preview-wrap class="hidden mb-3 flex items-center justify-between gap-4 rounded-[2px] border border-hairline bg-surface-soft p-2.5 text-left">
            <div class="flex items-center gap-3 min-w-0">
                <img data-dropzone-preview src="" alt="Pratinjau file baru" class="h-12 w-16 rounded-[2px] object-cover object-center border border-hairline shrink-0">
                <div class="min-w-0">
                    <p data-dropzone-filename class="font-mono text-xs text-ink truncate"></p>
                    <p class="font-mono text-[10px] uppercase tracking-wider text-silver">Siap diunggah</p>
                </div>
            </div>
            <button type="button" data-dropzone-clear class="font-mono text-[11px] uppercase tracking-wider text-primary hover:underline px-2 py-1 shrink-0">
                Ganti
            </button>
        </div>

        <div data-dropzone-placeholder class="space-y-1.5">
            <p class="font-mono text-xs uppercase tracking-[2px] text-ink group-hover:text-primary transition-colors">
                Tarik gambar ke sini atau klik untuk memilih
            </p>
            <p class="font-mono text-[11px] tracking-wider text-muted">
                {{ $hint }}
            </p>
        </div>
    </div>
</div>
