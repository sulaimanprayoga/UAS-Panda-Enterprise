@extends('layouts.auth')

@section('content')
    <div class="sp-landing">
        <img class="sp-logo-img" src="{{ asset('assets/img/logo-full.png') }}" alt="Sleepy Panda">

        <div class="sp-landing-spacer"></div>

        <div class="sp-auth-subtitle sp-landing-subtitle">
            Mulai dengan masuk atau
            mendaftar untuk melihat analisa
            tidur mu
        </div>

        <div class="sp-landing-actions d-grid gap-2">
            <a href="{{ route('login') }}" class="btn btn-sp">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-sp-outline">Daftar</a>
        </div>
    </div>
@endsection
