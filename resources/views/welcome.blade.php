@extends('layouts.store')

@section('title', 'Welcome — Rollerdash')

@section('content')
    <main class="welcome-page">
        <h1>Welcome to Rollerdash</h1>
        <a href="{{ route('storefront.index') }}">Visit the store</a>
    </main>
@endsection
