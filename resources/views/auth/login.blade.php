@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="grid gap-2">
        <h1 class="text-2xl font-bold">Masuk ke akunmu</h1>
        <p class="text-sm leading-6 text-muted">Atur jadwal tugas dan kesehatanmu dengan lebih teratur.</p>
    </div>

    @if (session('status'))
        <p class="mt-4 rounded-xl bg-success-soft p-3 text-sm text-success" role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 grid gap-4">
        @csrf

        <div class="grid gap-1.5">
            <label for="email" class="text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="min-h-12 rounded-xl border border-line bg-shell px-4 outline-none transition focus:border-brand">
            @error('email')
                <p id="email-error" class="text-sm text-brand" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-1.5">
            <label for="password" class="text-sm font-semibold">Kata sandi</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror class="min-h-12 rounded-xl border border-line bg-shell px-4 outline-none transition focus:border-brand">
            @error('password')
                <p id="password-error" class="text-sm text-brand" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="mt-1 min-h-12 rounded-xl bg-brand px-5 font-bold text-white transition hover:bg-brand-dark">Masuk</button>
    </form>

    <p class="mt-5 text-center text-sm text-muted">Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-brand hover:text-brand-dark">Daftar</a>
    </p>
@endsection
