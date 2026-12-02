@extends('layouts.store')

@section('title', 'Admin sign in — Rollerdash')

@section('content')
    <section class="blade-style-082">
        <div class="blade-style-083">
            <a class="blade-style-084" href="{{ route('storefront.index') }}">← Back to Rollerdash</a>
            <p class="blade-style-085">Staff access</p>
            <h1 class="blade-style-086">Welcome back.</h1>
            <p class="blade-style-087">Sign in untuk mengelola order dan persediaan toko.</p>
            <form class="blade-style-088" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div>
                    <label class="blade-style-089" for="email">Email</label>
                    <input class="blade-style-090" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email') <p class="field-error blade-style-091">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="blade-style-089" for="password">Password</label>
                    <input class="blade-style-090" id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password') <p class="field-error blade-style-091">{{ $message }}</p> @enderror
                </div>
                <label class="blade-style-092">
                    <input class="blade-style-093" type="checkbox" name="remember" value="1">
                    Keep me signed in
                </label>
                <button class="blade-style-094" type="submit">Sign in to dashboard</button>
            </form>
        </div>
    </section>
@endsection
