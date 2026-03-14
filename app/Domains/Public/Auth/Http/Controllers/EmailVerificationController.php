<?php

namespace App\Domains\Public\Auth\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

use App\Models\User;
use App\Http\Controllers\Controller;

class EmailVerificationController extends Controller
{
    /**
     * Verify email with token
     */
    public function verify(Request $request): Response
    {
        $token = $request->query('token');

        if (! $token) {
            return Inertia::render('public/auth/EmailVerification', [
                'status' => 'error',
                'message' => 'Token de verificación no válido.'
            ]);
        }

        $user = User::where('email_verification_token', $token)->first();

        if (! $user) {
            return Inertia::render('public/auth/EmailVerification', [
                'status' => 'error',
                'message' => 'Token de verificación no válido o expirado.'
            ]);
        }

        // Mark email as verified
        $user->markEmailAsVerified();

        return Inertia::render('public/auth/EmailVerification', [
            'status' => 'success',
            'message' => '¡Tu cuenta ha sido verificada exitosamente!'
        ]);
    }

    /**
     * Resend email verification
     */
    public function resendEmailVerification(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        User::sendEmailVerification($user);
        return back();
    }

    /**
     * Show verification notice page
     */
    public function notice(Request $request): Response
    {
        return Inertia::render('public/auth/VerificationNotice', [
            'email' => $request->query('email'),
        ]);
    }
}
