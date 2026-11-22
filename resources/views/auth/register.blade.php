@extends('layouts.auth')
@section('title', 'إنشاء حساب')

@section('content')
    <h1>إنشاء حساب طالب</h1>
    <p class="sub">محتاج كود الانضمام اللي المدرّس إداهولك.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="join_code">كود الانضمام</label>
        <input id="join_code" name="join_code" type="text" class="field-input ltr" value="{{ old('join_code') }}" required maxlength="16" autocomplete="off" style="text-transform: uppercase; letter-spacing: 3px;">
        @error('join_code')<p class="err">{{ $message }}</p>@enderror

        <label for="name">الاسم</label>
        <input id="name" name="name" type="text" class="field-input" value="{{ old('name') }}" required autocomplete="name">
        @error('name')<p class="err">{{ $message }}</p>@enderror

        <label for="email">الإيميل</label>
        <input id="email" name="email" type="email" class="field-input ltr" value="{{ old('email') }}" required autocomplete="email">
        @error('email')<p class="err">{{ $message }}</p>@enderror

        <label for="password">كلمة المرور</label>
        <input id="password" name="password" type="password" class="field-input ltr" required autocomplete="new-password">
        @error('password')<p class="err">{{ $message }}</p>@enderror

        <label for="password_confirmation">تأكيد كلمة المرور</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="field-input ltr" required autocomplete="new-password">

        <button type="submit" class="btn">إنشاء الحساب</button>
    </form>

    <div class="auth-links"><span>عندك حساب؟</span><a href="{{ route('login') }}">سجّل دخولك</a></div>
@endsection
