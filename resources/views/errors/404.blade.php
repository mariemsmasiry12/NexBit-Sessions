@extends('layouts.auth')
@section('title', 'الصفحة مش موجودة')

@section('content')
    <p style="margin:0;font-size:64px;font-weight:700;line-height:1;background:var(--brand-gradient);-webkit-background-clip:text;background-clip:text;color:transparent;direction:ltr;">404</p>
    <h1 style="margin-top:12px">الصفحة مش موجودة</h1>
    <p class="sub">الرابط ده غلط أو الصفحة اتنقلت.</p>
    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="btn">{{ auth()->check() ? 'رجوع للوحتك' : 'رجوع للرئيسية' }}</a>
@endsection
