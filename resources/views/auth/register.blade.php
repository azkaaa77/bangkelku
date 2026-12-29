@extends('layouts.public')

@section('title', 'Daftar Pelanggan | '.config('workshop.name'))

@section('content')
    <section class="pt-14 pb-20 lg:pb-28">
        <div class="mx-auto max-w-lg px-4 sm:px-6">
            <div class="rounded-[2px] border border-hairline workshop-surface-texture p-6 sm:p-8">
                <p class="font-mono text-[11px] uppercase tracking-[2px] text-silver">Akun Baru</p>
                <h1 class="mt-2 font-display text-3xl uppercase tracking-[2px] text-ink">DAFTAR PELANGGAN</h1>

                @if($errors->any())
                    <div role="alert" class="mt-5 rounded-[2px] border border-primary bg-canvas/80 p-4 text-sm text-ink">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" data-turbo="false" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="reg_name" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nama Lengkap</label>
                        <input id="reg_name" name="name" type="text" required value="{{ old('name') }}" placeholder="Nama Anda" class="input-underline">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg_email" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Email</label>
                            <input id="reg_email" name="email" type="email" required value="{{ old('email') }}" placeholder="email@contoh.id" class="input-underline">
                        </div>
                        <div>
                            <label for="reg_phone" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Nomor WhatsApp</label>
                            <input id="reg_phone" name="phone" type="text" required value="{{ old('phone') }}" placeholder="0812xxxxxxxx" class="input-underline">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="reg_pass" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Kata Sandi</label>
                            <input id="reg_pass" name="password" type="password" required minlength="8" class="input-underline">
                        </div>
                        <div>
                            <label for="reg_pass_conf" class="block font-mono text-[11px] uppercase tracking-[2px] text-muted">Konfirmasi Sandi</label>
                            <input id="reg_pass_conf" name="password_confirmation" type="password" required minlength="8" class="input-underline">
                        </div>
                    </div>
                    <button type="submit" class="btn-pill w-full">Buat Akun</button>
                </form>

                <p class="mt-6 border-t border-hairline pt-5 text-sm text-muted">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-silver hover:text-ink hover:underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection
