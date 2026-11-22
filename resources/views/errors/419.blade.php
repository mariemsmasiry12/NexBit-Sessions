@extends('layouts.auth')
@section('title', 'انتهت الجلسة')

@section('content')
    <p style="margin:0;font-size:64px;font-weight:700;line-height:1;background:var(--brand-gradient);-webkit-background-clip:text;background-clip:text;color:transparent;direction:ltr;">419</p>
    <h1 style="margin-top:12px">انتهت الجلسة</h1>
    <p class="sub">الصفحة فضلت مفتوحة وقت طويل. حدّثيها وجرّبي تاني.</p>
    <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="btn">{{ auth()->check() ? 'رجوع للوحتك' : 'رجوع للرئيسية' }}</a>
@endsection
