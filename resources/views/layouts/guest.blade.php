<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @php $companyName = \App\Models\Setting::get('company_name', config('app.name')); @endphp
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700&display=swap" rel="stylesheet" />
        <script>
        (function(){
            const t = localStorage.getItem('theme');
            if(t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)){
                document.documentElement.classList.add('dark');
            }
        })();
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @if($themeCss = \App\Services\ThemeService::css())
        <style>{!! $themeCss !!}</style>
        @endif
        {!! \App\Services\ThemeService::renderHook('head') !!}
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-950 text-gray-800 dark:text-gray-200">
        {!! \App\Services\ThemeService::renderHook('body-start') !!}
        {{-- Loading Bar --}}
        <div id="loading-bar"></div>

        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            {{-- Heading above card — Pterodactyl style --}}
            <h1 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">{{ $heading ?? 'Login to Continue' }}</h1>

            {{-- Login Card --}}
            <div class="w-full sm:max-w-lg bg-white dark:bg-gray-700 rounded shadow-md overflow-hidden page-content">
                <div class="p-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-6 text-[11px] text-gray-400 dark:text-gray-500">&copy; {{ date('Y') }} {{ $companyName }}. Powered by MizoBilling.</p>
        </div>

        <script>
        (function(){
            var bar = document.getElementById('loading-bar');
            document.addEventListener('submit', function() {
                bar.className = '';
                bar.offsetWidth;
                bar.className = 'loading';
            });
            window.addEventListener('pageshow', function() {
                bar.className = 'done';
            });
        })();
        </script>
        {!! \App\Services\ThemeService::renderHook('body-end') !!}
    </body>
</html>
