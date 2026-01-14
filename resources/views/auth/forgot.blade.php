@extends('layouts.auth')

@section('content')
    <img class="sp-logo-img" src="{{ asset('assets/img/logo-full.png') }}" alt="Sleepy Panda">

    <div class="sp-auth-subtitle">
        Lupa password?<br>
        Masukkan email kamu untuk menerima OTP & password
    </div>

    @if ($errors->has('general'))
        <div class="alert alert-sp">
            {{ $errors->first('general') }}
        </div>
    @endif

    @if ($errors->has('email'))
        <div class="alert alert-sp">
            {{ $errors->first('email') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" style="border-radius:12px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.forgot.submit') }}">
        @csrf

        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text" style="background:transparent;border:0;color:rgba(255,255,255,.75);">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="text" name="email" value="{{ old('email', $prefillEmail) }}"
                       class="form-control sp-input" placeholder="Email">
            </div>
        </div>

        <button type="submit" class="btn btn-sp w-100">Reset Password</button>

        <div class="text-center mt-3" style="font-size:13px; opacity:.85;">
            <a href="{{ route('login') }}" style="text-decoration:underline;">Kembali ke Login</a>
        </div>
    </form>
@endsection
