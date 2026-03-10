<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $companyName = \App\Models\Setting::get('company_name', config('app.name')); @endphp
    <title>{{ $pageTitle ?? 'Dashboard' }} — {{ $companyName }}</title>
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
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-950 text-gray-800 dark:text-gray-200 min-h-screen">
    {!! \App\Services\ThemeService::renderHook('body-start') !!}
    {{-- Loading Bar --}}
    <div id="loading-bar"></div>

    {{-- Top Navigation Bar --}}
    <nav class="bg-white dark:bg-gray-900 shadow-md relative z-20">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-14">
                {{-- Left: Logo + Nav --}}
                <div class="flex items-center gap-6">
                    <a href="{{ auth()->check() ? route('dashboard') : route('store') }}" class="flex items-center gap-2 shrink-0">
                        <div class="w-6 h-6 rounded bg-cyan-600 flex items-center justify-center">
                            <span class="text-white font-bold text-[11px]">{{ strtoupper(substr($companyName, 0, 1)) }}</span>
                        </div>
                        <span class="font-semibold text-sm hidden sm:inline">{{ $companyName }}</span>
                    </a>
                    <div class="hidden sm:flex items-center gap-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('dashboard') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Dashboard</a>
                        @endauth
                        <a href="{{ route('store') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('store') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Store</a>
                        @auth
                            <a href="{{ route('services.index') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('services.*') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Services</a>
                            <a href="{{ route('invoices.index') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('invoices.*') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Invoices</a>
                            <a href="{{ route('payments.index') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('payments.*') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Payments</a>
                            <a href="{{ route('tickets.index') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('tickets.*') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Tickets</a>
                        @endauth
                        <a href="{{ route('announcements') }}" class="px-3 py-1.5 rounded text-[13px] font-medium {{ request()->routeIs('announcements') ? 'text-gray-900 dark:text-white bg-gray-100 dark:bg-gray-800' : 'text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}">Announcements</a>
                    </div>
                </div>

                {{-- Right: User/Actions --}}
                <div class="flex items-center gap-2">
                    <button onclick="toggleTheme()" class="p-2 rounded text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" title="Toggle theme">
                        <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="p-2 rounded text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" title="Admin">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </a>
                        @endif
                        <div class="hidden sm:flex items-center gap-2 pl-2 border-l border-gray-200 dark:border-gray-700 ml-1">
                            <span class="text-[12px] text-gray-500 dark:text-gray-400">${{ number_format(auth()->user()->balance ?? 0, 2) }}</span>
                            <span class="text-[13px] font-medium">{{ auth()->user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="p-2 rounded text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" title="Sign out">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded text-[13px] font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">Sign In</a>
                        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded text-[13px] font-medium bg-cyan-600 text-white hover:bg-cyan-500">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Sub Navigation (slot for pages that need it) --}}
    @if(isset($subNav))
    <div class="bg-gray-50 dark:bg-gray-700 shadow-sm">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 flex items-center gap-1 overflow-x-auto">
            {{ $subNav }}
        </div>
    </div>
    @endif

    {!! \App\Services\ThemeService::renderHook('after-nav') !!}

    {{-- Mobile Navigation --}}
    <div class="sm:hidden bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 px-4 py-2 flex items-center gap-2 overflow-x-auto">
        @auth
            <a href="{{ route('dashboard') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Dashboard</a>
        @endauth
        <a href="{{ route('store') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('store') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Store</a>
        @auth
            <a href="{{ route('services.index') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('services.*') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Services</a>
            <a href="{{ route('invoices.index') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('invoices.*') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Invoices</a>
            <a href="{{ route('payments.index') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('payments.*') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Payments</a>
            <a href="{{ route('tickets.index') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('tickets.*') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Tickets</a>
        @endauth
        <a href="{{ route('announcements') }}" class="px-2.5 py-1 rounded text-[12px] font-medium whitespace-nowrap {{ request()->routeIs('announcements') ? 'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}">Announcements</a>
    </div>

    {{-- Main Content --}}
    <main class="max-w-[1200px] mx-auto px-4 sm:px-6 py-6 sm:py-10 page-content">
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded border-l-4 border-green-500 bg-green-50 dark:bg-green-500/15 text-[13px] text-green-800 dark:text-green-200">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 px-4 py-3 rounded border-l-4 border-red-500 bg-red-50 dark:bg-red-500/15 text-[13px] text-red-800 dark:text-red-200">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 px-4 py-3 rounded border-l-4 border-red-500 bg-red-50 dark:bg-red-500/15 text-[13px] text-red-800 dark:text-red-200">
                <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        {!! \App\Services\ThemeService::renderHook('before-content') !!}
        {{ $slot }}
        {!! \App\Services\ThemeService::renderHook('after-content') !!}
    </main>

    {!! \App\Services\ThemeService::renderHook('before-footer') !!}
    {{-- Footer --}}
    <footer class="max-w-[1200px] mx-auto px-4 sm:px-6 pb-6">
        <p class="text-[11px] text-gray-400 dark:text-gray-500 text-center">&copy; {{ date('Y') }} {{ $companyName }}. Powered by MizoBilling.</p>
    </footer>

<script>
function toggleTheme() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
}
(function(){
    var bar = document.getElementById('loading-bar');
    document.addEventListener('click', function(e) {
        var a = e.target.closest('a[href]');
        if (a && !a.target && !a.getAttribute('href').startsWith('#') && !a.getAttribute('href').startsWith('javascript') && a.hostname === location.hostname) {
            bar.className = '';
            bar.offsetWidth;
            bar.className = 'loading';
        }
    });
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
