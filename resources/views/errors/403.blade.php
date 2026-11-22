@extends('layouts.auth')
@section('title', 'مش مسموحلك')

@section('content')
    <p style="margin:0;font-size:64px;font-weight:700;line-height:1;background:var(--brand-gradient);-webkit-background-clip:text;background-clip:text;color:transparent;direction:ltr;">403</p>
    <h1 style="margin-top:12px">مش مسموحلك</h1>
    <p class="sub">{{ $exception->getMessage() ?: 'مش مسموحلك تدخل الصفحة دي.' }}</p>
    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="btn">{{ auth()->check() ? 'رجوع للوحتك' : 'رجوع للرئيسية' }}</a>
@endsection
