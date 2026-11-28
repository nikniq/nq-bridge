@extends('layouts.app')
@section('title', 'Create account')
@section('content')<main class="auth"><span class="eyebrow">Keep your scores</span><h1>Pull up a chair.</h1><p>Create a free account to record your bridge results.</p>
    @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('register') }}">@csrf
        <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required autocomplete="name"></div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></div>
        <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" minlength="8" required autocomplete="new-password"></div>
        <div class="field"><label for="password_confirmation">Confirm password</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password"></div>
        <button class="button" type="submit">Create account</button>
    </form><p style="margin-top:22px">Already have an account? <a href="{{ route('login') }}">Log in</a></p></main>@endsection
