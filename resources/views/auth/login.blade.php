<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="block w-full rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 text-sm p-3 focus:ring-cyan-500 focus:border-cyan-500">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="mt-4">
            <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="block w-full rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 text-sm p-3 focus:ring-cyan-500 focus:border-cyan-500">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <button type="submit" class="w-full mt-6 px-4 py-3 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm uppercase tracking-wide transition-colors duration-150">
            Login
        </button>

        <div class="text-center mt-4">
            @if (Route::has('password.request'))
                <a class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200" href="{{ route('password.request') }}">
                    Forgot Password?
                </a>
            @endif
        </div>

        <div class="text-center mt-3 border-t border-gray-100 dark:border-gray-600 pt-4">
            <span class="text-xs text-gray-400 dark:text-gray-500">Don't have an account?</span>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-cyan-600 dark:text-cyan-400 hover:underline ml-1">Register</a>
        </div>
    </form>
</x-guest-layout>
