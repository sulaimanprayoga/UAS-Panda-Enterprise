@extends('layouts.admin')

@section('content')
    <div class="sp-page-title">{{ $title ?? 'Page' }}</div>

    <div class="sp-card">
        <div class="sp-card-inner">
            <p style="opacity:.85; font-size:16px; margin:0;">
                {{ $message ?? 'Coming soon.' }}
            </p>
        </div>
    </div>
@endsection
