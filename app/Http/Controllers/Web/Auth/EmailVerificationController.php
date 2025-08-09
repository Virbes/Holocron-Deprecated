<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmailVerificationController extends Controller
{
    /**
     * Verify email with token
     */
    public function verify(Request $request): Response
    {
        $token = $request->query('token');

        if (! $token) {
            return Inertia::render('auth/EmailVerification', [
                'status' => 'error',
                'message' => 'Token de verificación no válido.'
            ]);
        }

        $user = User::where('email_verification_token', $token)->first();

        if (! $user) {
            return Inertia::render('auth/EmailVerification', [
                'status' => 'error',
                'message' => 'Token de verificación no válido o expirado.'
            ]);
        }

        // Mark email as verified
        $user->markEmailAsVerified();

        return Inertia::render('auth/EmailVerification', [
            'status' => 'success',
            'message' => '¡Tu cuenta ha sido verificada exitosamente!'
        ]);
    }

    /**
     * Show verification notice page
     */
    public function notice(): Response
    {
        return Inertia::render('auth/VerificationNotice');
    }
}
