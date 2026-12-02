@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1 class="text-2xl font-bold mb-2">Welcome to {{ config('app.name') }}</h1>
    <p class="text-slate-600 mb-5">Your central company portal built with Laravel {{ app()->version() }}.</p>

    <div class="bg-slate-50 border border-slate-200 rounded-md p-4">
        <h2 class="font-semibold mb-2">Application Information</h2>
        <ul class="text-sm space-y-1 text-slate-700">
            <li><strong>App Name:</strong> {{ config('app.name') }}</li>
            <li><strong>Environment:</strong> {{ config('app.env') }}</li>
            <li><strong>App URL:</strong> {{ config('app.url') }}</li>
            <li><strong>Debug Mode:</strong> {{ config('app.debug') ? 'Enabled' : 'Disabled' }}</li>
            <li><strong>Database:</strong> {{ config('database.default') }}</li>
        </ul>
    </div>
@endsection
