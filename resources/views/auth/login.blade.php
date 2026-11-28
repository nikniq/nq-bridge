@extends('layouts.app')
@section('title', 'Log in')
@section('content')<main class="auth"><span class="eyebrow">Your bridge table</span><h1>Welcome back.</h1><p>Log in to see your saved scores and keep your record going.</p>
    @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('login') }}">@csrf
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus></div>
        <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
        <label style="font-size:13px;display:flex;gap:8px;align-items:center;margin:12px 0 20px"><input type="checkbox" name="remember"> Keep me signed in</label>
        <button class="button" type="submit">Log in</button>
    </form><p style="margin-top:22px">New to the table? <a href="{{ route('register') }}">Create an account</a></p></main>@endsection
