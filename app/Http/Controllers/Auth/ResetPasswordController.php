<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Aturan password baru sama dengan saat registrasi.
     */
    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)->letters()->numbers()],
        ];
    }

    protected function validationErrorMessages()
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ];
    }

    /**
     * Simpan password baru TANPA langsung login. Bawaan Laravel langsung me-login-kan
     * pengguna, sehingga akun yang belum divalidasi admin bisa melewati pemeriksaan
     * validasi di LoginController. Pengguna kini diarahkan ke halaman masuk.
     */
    protected function resetPassword($user, $password)
    {
        $this->setUserPassword($user, $password);
        $user->setRememberToken(\Illuminate\Support\Str::random(60));
        $user->save();

        event(new \Illuminate\Auth\Events\PasswordReset($user));
    }

    protected function sendResetResponse(\Illuminate\Http\Request $request, $response)
    {
        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan masuk dengan password baru Anda.');
    }

    protected function sendResetFailedResponse(\Illuminate\Http\Request $request, $response)
    {
        $pesan = $response === \Illuminate\Support\Facades\Password::INVALID_TOKEN
            ? 'Tautan atur ulang sudah tidak berlaku. Silakan minta tautan baru.'
            : 'Password tidak dapat diubah. Periksa email Anda lalu coba lagi.';

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $pesan]);
    }

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/home';
}
