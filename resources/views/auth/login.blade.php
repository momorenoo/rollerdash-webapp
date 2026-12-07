@extends('layouts.store')

@section('title', 'Admin sign in — Rollerdash')

@section('content')
    <section class="admin-login" aria-labelledby="admin-login-title">
        <div class="admin-login__card admin-glass">
            <a class="admin-login__back" href="{{ route('storefront.index') }}">
                <span aria-hidden="true">←</span>
                Back to Rollerdash
            </a>
            <p class="admin-login__eyebrow">Staff access</p>
            <h1 id="admin-login-title" class="admin-login__title">Welcome back.</h1>
            <p class="admin-login__description">Sign in untuk mengelola order dan persediaan toko.</p>
            <form class="admin-login__form" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="admin-login__field">
                    <label class="admin-login__label" for="email">Email</label>
                    <input
                        class="admin-login__input"
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        @if ($errors->has('email'))
                            aria-invalid="true"
                            aria-describedby="email-error"
                        @endif
                        required
                        autofocus
                    >
                    @error('email')
                        <p class="admin-login__error" id="email-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="admin-login__field">
                    <label class="admin-login__label" for="password">Password</label>
                    <input
                        class="admin-login__input"
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        @if ($errors->has('password'))
                            aria-invalid="true"
                            aria-describedby="password-error"
                        @endif
                        required
                    >
                    @error('password')
                        <p class="admin-login__error" id="password-error">{{ $message }}</p>
                    @enderror
                </div>
                <label class="admin-login__remember">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Keep me signed in
                </label>
                <button class="admin-login__submit" type="submit">Sign in to dashboard</button>
            </form>
            <p class="admin-login__footer"><span aria-hidden="true"></span> Rollerdash staff portal</p>
        </div>
    </section>
@endsection
