@extends('layouts.admin')

@section('title', 'Moderasi Ulasan | '.config('workshop.name'))

@section('content')
    <div class="border-b border-hairline pb-6">
        <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Umpan Balik Pelanggan</p>
        <h1 class="mt-1 font-display text-3xl uppercase tracking-[2px] text-ink">MODERASI ULASAN</h1>
    </div>

    <!-- Rating Breakdown Visual Header -->
    @php $revTotalSafe = max(1, $totalReviews); @endphp
    <div class="mt-6 rounded-[2px] border border-hairline workshop-surface-texture p-5 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        <div class="md:col-span-4 border-b md:border-b-0 md:border-r border-hairline pb-4 md:pb-0 md:pr-6">
            <p class="font-mono text-[11px] uppercase tracking-[2px] text-muted">Rata-Rata Penilaian</p>
            <p class="mt-2 font-mono text-4xl tabular-nums text-ink">{{ $avgRating }} <span class="text-base text-muted">/ 5</span></p>
            <p class="mt-1 font-mono text-xs tabular-nums text-silver">{{ $totalReviews }} ulasan tercatat</p>
        </div>
        <div class="md:col-span-8 space-y-2">
            @foreach($ratingStats as $star => $count)
                @php $pct = (int) round(($count / $revTotalSafe) * 100); @endphp
                <div class="flex items-center gap-3 text-xs">
                    <span class="w-12 font-mono tabular-nums text-silver">{{ $star }}/5</span>
                    <div class="flex-1 h-1.5 bg-canvas/80 border border-hairline overflow-hidden">
                        <div class="h-full bg-primary" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="w-8 text-right font-mono tabular-nums text-ink">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-8 space-y-4">
        @forelse($reviews as $review)
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="min-w-0 max-w-2xl">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-display text-lg uppercase text-ink">{{ $review->user?->name ?? 'Pelanggan' }}</span>
                        <span class="rounded-full border border-dark-red px-2.5 py-0.5 font-mono text-xs uppercase text-ink tabular-nums whitespace-nowrap">Rating {{ $review->rating }}/5</span>
                        <span class="rounded-full border px-2.5 py-0.5 font-mono text-[11px] uppercase whitespace-nowrap {{ $review->is_approved ? 'border-success/50 text-success' : 'border-hairline text-muted' }}">
                            {{ $review->is_approved ? 'Tampil di Publik' : 'Disembunyikan' }}
                        </span>
                    </div>
                    <p class="mt-2 text-sm text-body">{{ $review->comment }}</p>
                </div>

                <div class="flex items-center gap-4 shrink-0">
                    <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-pill btn-pill-muted !px-4 !py-2 !min-h-[40px] !text-[11px]">
                            {{ $review->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Hapus ulasan ini?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-xs uppercase tracking-[1.5px] text-primary hover:underline px-2 py-2">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-8 text-sm text-muted">Belum ada ulasan pelanggan.</div>
        @endforelse
    </div>

    @if($reviews->hasPages())
        <div class="mt-8">{{ $reviews->links() }}</div>
    @endif
@endsection
