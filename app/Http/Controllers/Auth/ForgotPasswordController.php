<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | Mengirim email tautan atur ulang password.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Pesan yang sama untuk email terdaftar maupun tidak, agar formulir ini tidak bisa
     * dipakai untuk menebak email siapa saja yang punya akun.
     */
    private const PESAN_TERKIRIM = 'Jika email tersebut terdaftar, tautan untuk mengatur ulang password telah dikirim. Periksa kotak masuk atau folder spam Anda.';

    protected function validateEmail(Request $request)
    {
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);
    }

    protected function sendResetLinkResponse(Request $request, $response)
    {
        return back()->with('status', self::PESAN_TERKIRIM);
    }

    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        if ($response === Password::RESET_THROTTLED) {
            throw ValidationException::withMessages([
                'email' => ['Tautan baru saja dikirim. Tunggu beberapa saat sebelum meminta lagi.'],
            ]);
        }

        // Email tidak terdaftar: tampilkan pesan yang sama seperti berhasil.
        return back()->with('status', self::PESAN_TERKIRIM);
    }
}
