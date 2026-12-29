@extends('layouts.public')

@section('title', 'Masuk | '.config('workshop.name'))

@section('content')
    <section class="pt-14 pb-20 lg:pb-28">
        <div class="mx-auto max-w-md px-4 sm:px-6">
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 sm:p-8">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Akses Akun</p>
                <h1 class="mt-2 font-display text-3xl uppercase tracking-[2px] text-ink">MASUK</h1>

                @if($errors->any())
                    <div role="alert" class="mt-5 rounded-[2px] border border-primary bg-canvas/80 p-4 text-sm text-ink">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" data-turbo="false" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Email</label>
                        <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" placeholder="email@contoh.id" class="input-underline">
                    </div>
                    <div>
                        <label for="password" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Kata Sandi</label>
                        <input id="password" name="password" type="password" required class="input-underline">
                    </div>
                    <div class="flex items-center gap-3">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 accent-[#e60013]">
                        <label for="remember" class="text-sm text-body">Ingat sesi saya</label>
                    </div>
                    <button type="submit" class="btn-pill w-full">Masuk</button>
                </form>

                <p class="mt-6 border-t border-hairline pt-5 text-sm text-muted">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" class="text-silver hover:text-ink hover:underline">Daftar sebagai pelanggan</a>
                </p>
            </div>
        </div>
    </section>
@endsection
