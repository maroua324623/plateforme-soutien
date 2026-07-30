<?php

namespace App\Http\Controllers\Auth;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->redirectBasedOnRole($user);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return $this->redirectBasedOnRole($user);
    }

    /**
     * Redirige l'utilisateur selon son rôle
     */
    protected function redirectBasedOnRole($user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()->intended(route('dashboard'));
        } elseif ($user->role === 'professeur') {
            return redirect()->intended(route('professeur.dashboard'));
        } elseif ($user->role === 'etudiant') {
            return redirect()->intended(route('etudiant.dashboard'));
        }

        // Par défaut
        return redirect()->intended(route('dashboard'));
    }
}
