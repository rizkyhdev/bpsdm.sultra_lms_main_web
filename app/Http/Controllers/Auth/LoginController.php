<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Tentukan redirect setelah login berdasarkan role user.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $user = Auth::user();
        if (!$user) {
            return route('dashboard');
        }

        $role = $user->role ?? null; // sesuaikan jika menggunakan package role

        if ($role === 'admin') {
            return route('admin.dashboard');
        }

        if ($role === 'instructor') {
            return route('instructor.dashboard');
        }

        // default: student
        return route('student.dashboard');
    }

    /**
     * Nama kolom formulir: peserta bisa masuk memakai NIP atau email.
     */
    public function username()
    {
        return 'login';
    }

    /**
     * Validasi formulir masuk.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'NIP atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);
    }

    /**
     * Kredensial: email bila berformat email, selain itu dianggap NIP (spasi diabaikan).
     */
    protected function credentials(Request $request)
    {
        $login = trim((string) $request->input('login'));

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            return ['email' => $login, 'password' => $request->input('password')];
        }

        return ['nip' => preg_replace('/\s+/', '', $login), 'password' => $request->input('password')];
    }

    /**
     * Pesan gagal masuk dalam bahasa Indonesia.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'login' => ['NIP/email atau password tidak sesuai. Periksa kembali lalu coba lagi.'],
        ]);
    }

    /**
     * Pesan saat terlalu banyak percobaan masuk (dibatasi oleh ThrottlesLogins).
     */
    protected function sendLockoutResponse(Request $request)
    {
        $detik = $this->limiter()->availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'login' => ["Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$detik} detik."],
        ])->status(429);
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(\Illuminate\Http\Request $request, $user)
    {
        // Check if user is validated
        if (!$user->is_validated) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')
                ->with('error', 'Akun Anda belum divalidasi oleh admin. Silakan tunggu persetujuan admin untuk dapat masuk ke sistem LMS.')
                ->withInput($request->only('login'));
        }

        return redirect()->intended($this->redirectPath());
    }
}
