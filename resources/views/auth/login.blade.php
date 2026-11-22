@extends('layouts.auth')
@section('title', 'تسجيل الدخول')

@section('content')
    <h1>تسجيل الدخول</h1>
    <p class="sub">طالب أو مدرّس أو أدمن، نفس الصفحة للكل.</p>

    @if (session('status'))<div class="ok">{{ session('status') }}</div>@endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">الإيميل</label>
        <input id="email" name="email" type="email" class="field-input ltr" value="{{ old('email') }}" required autofocus autocomplete="email">
        @error('email')<p class="err">{{ $message }}</p>@enderror

        <label for="password">كلمة المرور</label>
        <input id="password" name="password" type="password" class="field-input ltr" required autocomplete="current-password">
        @error('password')<p class="err">{{ $message }}</p>@enderror

        <label class="check"><input type="checkbox" name="remember" value="1"> فضّلني مسجّل دخول</label>

        <button type="submit" class="btn">دخول</button>
    </form>

    <div class="auth-links">
        <a href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
        <a href="{{ route('register') }}">عندي كود انضمام</a>
    </div>
@endsection
