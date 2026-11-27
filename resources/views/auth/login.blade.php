@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <h2>Log in</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        @error('email') <small>{{ $message }}</small> @enderror

        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        @error('password') <small>{{ $message }}</small> @enderror

        <button type="submit">Log in</button>
    </form>

    <p>No account yet? <a href="{{ route('register') }}">Create one</a>.</p>
@endsection