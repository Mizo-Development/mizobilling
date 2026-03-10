<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorChallengeController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('2fa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $userId = $request->session()->get('2fa_user_id');
        $remember = $request->session()->get('2fa_remember', false);

        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);
        $code = $request->code;

        // Try TOTP code first
        if (strlen($code) === 6 && ctype_digit($code)) {
            $google2fa = new Google2FA();
            $secret = Crypt::decryptString($user->tfa_secret);

            if ($google2fa->verifyKey($secret, $code)) {
                return $this->completeLogin($request, $user, $remember);
            }
        }

        // Try backup code
        $backupCodes = $user->tfa_backup_codes ?? [];
        if (in_array($code, $backupCodes, true)) {
            $user->update([
                'tfa_backup_codes' => array_values(array_diff($backupCodes, [$code])),
            ]);
            return $this->completeLogin($request, $user, $remember);
        }

        return back()->withErrors(['code' => 'The provided two-factor code is invalid.']);
    }

    protected function completeLogin(Request $request, User $user, bool $remember): RedirectResponse
    {
        $request->session()->forget(['2fa_user_id', '2fa_remember']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
