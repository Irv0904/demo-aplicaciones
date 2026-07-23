<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PragmaRX\Google2FAQRCode\Google2FA;

class TwoFactorController extends Controller
{
    public function setup(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->google2fa_enabled) {
            return redirect()->route('dashboard');
        }

        $google2fa = new Google2FA();

        if (! $user->google2fa_secret) {
            $user->google2fa_secret = $google2fa->generateSecretKey();
            $user->save();
        }

        $qrCodeInline = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('auth.two-factor-setup', [
            'qrCodeInline' => $qrCodeInline,
            'secret' => $user->google2fa_secret,
        ]);
    }

    public function confirmSetup(Request $request): RedirectResponse
    {
        $request->validate(['codigo' => ['required', 'string']]);

        $user = $request->user();
        $google2fa = new Google2FA();

        if (! $google2fa->verifyKey($user->google2fa_secret, $request->string('codigo'))) {
            return back()->withErrors(['codigo' => 'El código ingresado no es válido.']);
        }

        $user->google2fa_enabled = true;
        $user->save();

        $request->session()->put('2fa_verified', true);

        return redirect()->intended(route('dashboard'));
    }

    public function challenge(): View
    {
        return view('auth.two-factor-challenge');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate(['codigo' => ['required', 'string']]);

        $user = $request->user();
        $google2fa = new Google2FA();

        if (! $google2fa->verifyKey($user->google2fa_secret, $request->string('codigo'))) {
            return back()->withErrors(['codigo' => 'El código ingresado no es válido.']);
        }

        $request->session()->put('2fa_verified', true);

        return redirect()->intended(route('dashboard'));
    }
}
