<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-300 text-center">
        <svg class="mx-auto h-12 w-12 text-cyan-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        <p>Enter the 6-digit code from your authenticator app, or use one of your backup codes.</p>
    </div>

    <form method="POST" action="{{ route('two-factor.challenge') }}">
        @csrf

        <div>
            <label for="code" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-1">
                Authentication Code
            </label>
            <input id="code" type="text" name="code" required autofocus autocomplete="one-time-code"
                class="block w-full rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 text-sm p-3 focus:ring-cyan-500 focus:border-cyan-500 tracking-widest text-center text-lg font-mono"
                placeholder="000000">
            <x-input-error :messages="$errors->get('code')" class="mt-1" />
        </div>

        <button type="submit" class="w-full mt-6 px-4 py-3 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm uppercase tracking-wide transition-colors duration-150">
            Verify
        </button>
    </form>

    <div class="text-center mt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                Cancel &amp; Logout
            </button>
        </form>
    </div>
</x-guest-layout>
