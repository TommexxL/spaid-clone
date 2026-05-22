<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\TwoFactorLoginCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if ((bool) session()->get('two_factor_confirmed', false)) {
            return redirect()->route('patient.profile.edit');
        }

        return view('auth.two-factor');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();

        if (
            ! $user->two_factor_code ||
            $user->two_factor_expires_at?->isPast() ||
            ! hash_equals($user->two_factor_code, hash('sha256', $validated['code']))
        ) {
            throw ValidationException::withMessages([
                'code' => __('The verification code is invalid or expired.'),
            ]);
        }

        $user->forceFill([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        $request->session()->put('two_factor_confirmed', true);

        return redirect()->intended(route('patient.profile.edit'));
    }

    public function resend(Request $request): RedirectResponse
    {
        $code = (string) random_int(100000, 999999);

        $request->user()->forceFill([
            'two_factor_code' => hash('sha256', $code),
            'two_factor_expires_at' => now()->addMinutes(10),
        ])->save();

        $request->user()->notify(new TwoFactorLoginCode($code));

        return back()->with('status', 'two-factor-code-sent');
    }
}
