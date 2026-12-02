<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 max-w-3xl mx-auto px-5 py-8">
    <nav class="bg-slate-800 text-white px-4 py-3 rounded-lg mb-6 flex gap-5 text-sm font-medium">
        <a href="{{ route('home') }}" class="hover:underline">Home</a>
        <a href="{{ route('about') }}" class="hover:underline">About Us</a>
        <a href="{{ route('services') }}" class="hover:underline">Services</a>
        <a href="{{ route('contact') }}" class="hover:underline">Contact Us</a>
    </nav>

    <main class="bg-white border border-slate-200 rounded-lg p-6">
        @yield('content')
    </main>

    <footer class="mt-6 text-xs text-slate-500">
        {{ config('app.name') }} &bull;
        Env: {{ app()->environment() }} &bull;
        Laravel v{{ app()->version() }} &bull;
        PHP v{{ PHP_VERSION }}
    </footer>
</body>
</html>
