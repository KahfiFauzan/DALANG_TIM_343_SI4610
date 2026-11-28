<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Throwable;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Neither the log nor array mailer sends to a real inbox.
        // The array mailer is allowed during automated tests.
        if (in_array(config('mail.default'), ['log', 'array'], true) && config('app.env') !== 'testing') {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email reset password belum aktif. Admin perlu mengatur SMTP pada file .env.']);
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (Throwable $exception) {
            Log::error('DALANG failed to send password reset email', [
                'error' => $exception->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email tidak dapat dikirim. Periksa pengaturan SMTP atau hubungi admin.']);
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Permintaan reset baru saja dibuat. Tunggu sekitar 60 detik, lalu periksa email sebelum mencoba lagi.']);
        }

        // Avoid exposing which email addresses have accounts.
        if (in_array($status, [Password::RESET_LINK_SENT, Password::INVALID_USER], true)) {
            return back()->with('status', 'Jika email terdaftar, tautan reset password akan dikirim. Periksa Kotak Masuk dan Spam.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Permintaan reset password belum dapat diproses. Silakan coba lagi.']);
    }
}
