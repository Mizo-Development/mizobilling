<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Enable Two-Factor Authentication') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('error'))
                <div class="p-4 bg-red-500/10 border border-red-500/30 rounded-lg text-red-400 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="p-6 sm:p-8 bg-white dark:bg-gray-700 shadow sm:rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Set Up Authenticator</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
                    Scan the QR code below with your authenticator app (such as Google Authenticator, Authy, or 1Password), then enter the 6-digit code to verify.
                </p>

                <div class="flex flex-col md:flex-row gap-8">
                    {{-- QR Code --}}
                    <div class="flex-shrink-0">
                        <div class="bg-white p-4 rounded-lg inline-block">
                            {!! $qrCodeSvg !!}
                        </div>
                    </div>

                    {{-- Manual entry + verification --}}
                    <div class="flex-1 space-y-6">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-1">
                                Manual Entry Key
                            </label>
                            <code class="block p-3 bg-gray-100 dark:bg-gray-600 rounded text-sm font-mono text-gray-800 dark:text-gray-200 select-all break-all">
                                {{ $secret }}
                            </code>
                        </div>

                        <form method="POST" action="{{ route('two-factor.confirm') }}">
                            @csrf
                            <div>
                                <label for="code" class="block text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-300 mb-1">
                                    Verification Code
                                </label>
                                <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6" required autofocus autocomplete="one-time-code"
                                    class="block w-full rounded border-gray-300 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 text-sm p-3 focus:ring-cyan-500 focus:border-cyan-500 tracking-widest text-center text-lg font-mono"
                                    placeholder="000000">
                                <x-input-error :messages="$errors->get('code')" class="mt-1" />
                            </div>

                            <button type="submit" class="mt-4 w-full px-4 py-3 bg-cyan-600 text-white rounded hover:bg-cyan-500 font-semibold text-sm uppercase tracking-wide transition-colors duration-150">
                                Enable Two-Factor Authentication
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Backup codes --}}
            <div class="p-6 sm:p-8 bg-white dark:bg-gray-700 shadow sm:rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Backup Codes</h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
                    Store these backup codes in a secure place. They can be used to access your account if you lose your authenticator device. Each code can only be used once.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach($backupCodes as $code)
                        <code class="block p-2 bg-gray-100 dark:bg-gray-600 rounded text-center text-sm font-mono text-gray-800 dark:text-gray-200">
                            {{ $code }}
                        </code>
                    @endforeach
                </div>

                <p class="mt-3 text-xs text-yellow-600 dark:text-yellow-400">
                    <strong>Warning:</strong> These codes will not be shown again after you enable 2FA.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
