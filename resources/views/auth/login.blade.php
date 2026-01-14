@extends('layouts.auth')

@section('content')
    <img class="sp-logo-img" src="{{ asset('assets/img/logo-full.png') }}" alt="Sleepy Panda">

    <div class="sp-auth-subtitle">
        Masuk menggunakan akun yang<br> sudah kamu daftarkan
    </div>

    {{-- Success message (e.g., after register). For forgot-password success, it will be shown inside the panel. --}}
    @if (session('success') && empty($forgotOpen))
        <div class="alert alert-success" style="border-radius:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->has('general') && empty($forgotOpen))
        <div class="alert alert-sp">
            {{ $errors->first('general') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="mb-3">
            <div class="sp-input-wrap">
                <i class="bi bi-envelope sp-input-icon"></i>
                <input type="text" name="username" value="{{ old('username', session('prefill_email', '')) }}"
                    class="form-control sp-input" placeholder="Email" autocomplete="email">
            </div>
        </div>

        <div class="mb-2">
            <div class="sp-input-wrap">
                <i class="bi bi-lock sp-input-icon"></i>
                <input type="password" name="password" class="form-control sp-input"
                       placeholder="Password" autocomplete="current-password">
            </div>
        </div>

        <div class="d-flex justify-content-end mb-3">
            <a id="spForgotToggle" href="#" class="sp-forgot-link">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-sp w-100">Masuk</button>

        <div class="text-center mt-3" style="font-size:13px; opacity:.85;">
            Belum punya akun? <a href="{{ route('register') }}" style="text-decoration:underline;">Daftar</a>
        </div>
    </form>
@endsection

@section('overlay')
    {{-- Forgot Password bottom sheet (overlaps login like the example) --}}
    <div id="spForgotBackdrop" class="sp-forgot-backdrop {{ !empty($forgotOpen) ? 'open' : '' }}" aria-hidden="true"></div>

    <div id="spForgotPanel" class="sp-forgot-panel sp-forgot-sheet {{ !empty($forgotOpen) ? 'open' : '' }}" aria-hidden="{{ empty($forgotOpen) ? 'true' : 'false' }}">
        <button id="spForgotClose" type="button" class="sp-sheet-grip" aria-label="Tutup"></button>

        <div class="sp-forgot-title text-center">Lupa password?</div>
        <div class="sp-forgot-desc text-center">
            Inputkan lah email yang saat mendaftar dan
            sistem melalui email yang kamu gunakan untuk mendaftar.
        </div>

        @if ($errors->has('general'))
            <div class="alert alert-sp mt-2 mb-2">
                {{ $errors->first('general') }}
            </div>
        @endif

        @if ($errors->has('email'))
            <div class="alert alert-sp mt-2 mb-2">
                {{ $errors->first('email') }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mt-2 mb-2" style="border-radius:12px;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.forgot.submit') }}" class="mt-3">
            @csrf
            <div class="mb-3">
                <div class="sp-input-wrap">
                    <i class="bi bi-envelope sp-input-icon"></i>
                    <input type="text" name="email" value="{{ old('email', $prefillEmail ?? '') }}"
                           class="form-control sp-input" placeholder="Email" autocomplete="email">
                </div>
            </div>

            <button type="submit" class="btn btn-sp w-100">Reset Password</button>
        </form>
    </div>
@endsection
