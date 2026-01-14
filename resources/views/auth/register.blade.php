@extends('layouts.auth')

@section('content')
    <img class="sp-logo-img" src="{{ asset('assets/img/logo-full.png') }}" alt="Sleepy Panda">

    <div class="sp-auth-subtitle">
        Daftar menggunakan email yang<br> valid
    </div>

    @if ($errors->has('general'))
        <div class="alert alert-sp">
            {{ $errors->first('general') }}
        </div>
    @endif

    <div id="reg_msg" class="text-center mb-2" style="font-size:13px; color:rgba(255,255,255,.85);"></div>

    <form id="registerForm" method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div class="mb-3">
            <div class="sp-input-wrap">
                <i class="bi bi-envelope sp-input-icon"></i>
                <input id="reg_username" type="text" name="username" value="{{ old('username') }}"
                       class="form-control sp-input" placeholder="Email" autocomplete="email">
            </div>
        </div>

        <div class="mb-3">
            <div class="sp-input-wrap">
                <i class="bi bi-lock sp-input-icon"></i>
                <input id="reg_password" type="password" name="password"
                       class="form-control sp-input" placeholder="Password" autocomplete="new-password">
            </div>
        </div>

        <button id="reg_submit" type="submit" class="btn btn-sp w-100" disabled>Daftar</button>

        <div class="text-center mt-3" style="font-size:13px; opacity:.85;">
            Sudah punya akun? <a href="{{ route('login') }}" style="text-decoration:underline;">Masuk</a>
        </div>
    </form>
@endsection
