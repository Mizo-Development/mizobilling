<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    public function enable(Request $request): View
    {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $backupCodes = collect(range(1, 8))->map(fn () => Str::random(8))->toArray();

        $request->session()->put('2fa_setup_secret', $secret);
        $request->session()->put('2fa_setup_backup_codes', $backupCodes);

        $companyName = config('app.name', 'MizoBilling');
        $email = $request->user()->email;

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeUrl = $google2fa->getQRCodeUrl($companyName, $email, $secret);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);

        return view('auth.two-factor-enable', [
            'qrCodeSvg' => $qrCodeSvg,
            'secret' => $secret,
            'backupCodes' => $backupCodes,
        ]);
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|digits:6',
        ]);

        $secret = $request->session()->get('2fa_setup_secret');
        $backupCodes = $request->session()->get('2fa_setup_backup_codes');

        if (!$secret) {
            return redirect()->route('two-factor.enable')
                ->with('error', 'Session expired. Please try again.');
        }

        $google2fa = new Google2FA();

        if (!$google2fa->verifyKey($secret, $request->code)) {
            return back()->withErrors(['code' => 'The provided code is invalid. Please try again.']);
        }

        $request->user()->update([
            'tfa_secret' => Crypt::encryptString($secret),
            'tfa_enabled' => true,
            'tfa_backup_codes' => $backupCodes,
        ]);

        $request->session()->forget(['2fa_setup_secret', '2fa_setup_backup_codes']);

        return redirect()->route('profile.edit')
            ->with('success', 'Two-factor authentication has been enabled.');
    }

    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        if (!Hash::check($request->password, $request->user()->password)) {
            return back()->withErrors(['password' => 'The provided password is incorrect.']);
        }

        $request->user()->update([
            'tfa_secret' => null,
            'tfa_enabled' => false,
            'tfa_backup_codes' => null,
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Two-factor authentication has been disabled.');
    }
}
