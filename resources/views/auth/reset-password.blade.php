@extends('layouts.auth')
@section('title', 'كلمة مرور جديدة')

@section('content')
    <h1>كلمة مرور جديدة</h1>
    <p class="sub">اختار كلمة مرور جديدة لحسابك.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <label for="email">الإيميل</label>
        <input id="email" name="email" type="email" class="field-input ltr" value="{{ old('email', $email) }}" required>
        @error('email')<p class="err">{{ $message }}</p>@enderror

        <label for="password">كلمة المرور الجديدة</label>
        <input id="password" name="password" type="password" class="field-input ltr" required autocomplete="new-password">
        @error('password')<p class="err">{{ $message }}</p>@enderror

        <label for="password_confirmation">تأكيد كلمة المرور</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="field-input ltr" required autocomplete="new-password">

        <button type="submit" class="btn">حفظ</button>
    </form>
@endsection
