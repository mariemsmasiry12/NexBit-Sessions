@extends('layouts.auth')
@section('title', $role->label())

@section('content')
    <h1>أهلاً يا {{ $user->name }}</h1>
    <p class="sub">دورك: {{ $role->label() }}. اللوحة دي مؤقتة وبتتبني في المرحلة 3.</p>

    @if ($user->isStudent() && $user->cohorts->isNotEmpty())
        <p class="sub">مجموعاتك: {{ $user->cohorts->pluck('name')->join('، ') }}</p>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn">تسجيل الخروج</button>
    </form>
@endsection
