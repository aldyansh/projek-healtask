@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <div class="grid gap-2">
        <h1 class="text-2xl font-bold">Buat akun</h1>
        <p class="text-sm leading-6 text-muted">Simpan jadwal dan catatan kesehatanmu di Healtask.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 grid gap-4">
        @csrf

        <div class="grid gap-1.5">
            <label for="nama" class="text-sm font-semibold">Nama</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autofocus autocomplete="name" @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror class="min-h-12 rounded-xl border border-line bg-shell px-4 outline-none transition focus:border-brand">
            @error('nama')
                <p id="nama-error" class="text-sm text-brand" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="email" class="text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="min-h-12 rounded-xl border border-line bg-shell px-4 outline-none transition focus:border-brand">
            @error('email')
                <p id="email-error" class="text-sm text-brand" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="password" class="text-sm font-semibold">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror class="min-h-12 rounded-xl border border-line bg-shell px-4 outline-none transition focus:border-brand">
            @error('password')
                <p id="password-error" class="text-sm text-brand" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="password_confirmation" class="text-sm font-semibold">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="min-h-12 rounded-xl border border-line bg-shell px-4 outline-none transition focus:border-brand">
        </div>

        <button type="submit" class="mt-1 min-h-12 rounded-xl bg-brand px-5 font-bold text-white transition hover:bg-brand-dark">Buat akun</button>
    </form>

    <p class="mt-5 text-center text-sm text-muted">Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-brand hover:text-brand-dark">Masuk</a>
    </p>
@endsection
