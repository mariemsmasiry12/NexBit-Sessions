@extends('layouts.auth')
@section('title', 'نسيت كلمة المرور')

@section('content')
    <h1>نسيت كلمة المرور؟</h1>
    <p class="sub">اكتب إيميلك وهنبعتلك رابط إعادة التعيين.</p>

    @if (session('status'))<div class="ok">{{ session('status') }}</div>@endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="email">الإيميل</label>
        <input id="email" name="email" type="email" class="field-input ltr" value="{{ old('email') }}" required autofocus>
        @error('email')<p class="err">{{ $message }}</p>@enderror

        <button type="submit" class="btn">ابعتلي الرابط</button>
    </form>

    <div class="auth-links"><a href="{{ route('login') }}">رجوع لتسجيل الدخول</a></div>
@endsection
