<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class EmailVerificationOtpController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.verify-email', [
            'email' => old('email', $request->query('email', $request->user()?->email ?? '')),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'code' => ['required', 'digits:6'],
        ], [
            'code.digits' => __('Le code doit contenir exactement 6 chiffres.'),
        ]);

        $user = User::query()
            ->where('email', Str::lower($validated['email']))
            ->first();

        if (! $user || $user->hasVerifiedEmail() || ! $user->hasValidEmailVerificationCode($validated['code'])) {
            throw ValidationException::withMessages([
                'code' => __('Le code est invalide ou a expiré. Demandez un nouveau code puis réessayez.'),
            ]);
        }

        if (! $user->markEmailAsVerified()) {
            throw new RuntimeException('The user email could not be marked as verified.');
        }

        event(new Verified($user));

        return redirect()->route('login')
            ->with('status', __('Votre adresse e-mail a été validée. Vous pouvez maintenant vous connecter.'));
    }

    public function resend(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user = User::query()
            ->where('email', Str::lower($validated['email']))
            ->first();

        if ($user && ! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }

        return back()->with(
            'status',
            __('Si cette adresse correspond à un compte non validé, un nouveau code vient d’être envoyé.')
        );
    }
}
