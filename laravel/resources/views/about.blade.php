@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <h1 class="text-2xl font-bold mb-2">About Us</h1>
    <p class="text-slate-600">
        {{ config('app.name') }} builds reliable software solutions and modern web applications for growing teams.
    </p>
@endsection
