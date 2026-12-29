@props(['guestFallback' => null])
@php
    $hour = (int) now('Asia/Jakarta')->format('G');
    $period = match (true) {
        $hour >= 5 && $hour < 11 => 'Pagi',
        $hour >= 11 && $hour < 15 => 'Siang',
        $hour >= 15 && $hour < 18 => 'Sore',
        default => 'Malam',
    };

    $user = auth()->user();
    $firstName = $user ? trim(explode(' ', trim($user->name))[0] ?? '') : '';
    $text = $firstName !== ''
        ? "Selamat {$period}, {$firstName}"
        : ($guestFallback ?? "Selamat {$period}");
@endphp
<span {{ $attributes->merge(['class' => 'truncate whitespace-nowrap']) }}>{{ $text }}</span>
