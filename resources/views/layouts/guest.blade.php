<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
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
    </head>
    <body class="font-sans text-gray-800 dark:text-gray-200 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-950">
            <div class="mb-5">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded bg-cyan-600 flex items-center justify-center">
                        <span class="text-white font-bold text-sm">M</span>
                    </div>
                    <span class="font-semibold text-lg tracking-tight">MizoBilling</span>
                </a>
            </div>
            <div class="w-full sm:max-w-md px-6 py-6 bg-white dark:bg-gray-700 rounded shadow-md sm:rounded-lg">
                {{ $slot }}
            </div>
            <p class="mt-4 text-[11px] text-gray-400 dark:text-gray-500">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </body>
</html>
