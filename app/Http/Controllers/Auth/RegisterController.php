<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers {
        register as protected registerFromTrait;
    }

    /**
     * Rapikan input sebelum divalidasi: NIP hanya angka (spasi/titik diabaikan),
     * teks lain tanpa spasi berlebih.
     */
    public function register(Request $request)
    {
        $request->merge([
            'nip' => preg_replace('/\D/', '', (string) $request->input('nip')),
            'name' => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
            'jabatan' => trim((string) $request->input('jabatan')),
            'unit_kerja' => trim((string) $request->input('unit_kerja')),
        ]);

        return $this->registerFromTrait($request);
    }

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Tentukan redirect setelah registrasi berdasarkan role user.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $user = Auth::user();
        if (!$user) {
            return route('dashboard');
        }

        $role = $user->role ?? null;

        if ($role === 'admin') {
            return route('admin.dashboard');
        }

        if ($role === 'instructor') {
            return route('instructor.dashboard');
        }

        if ($role === 'supervisor') {
            return route('student.dashboard');
        }

        return route('student.dashboard');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            // NIP ASN terdiri dari 18 digit angka.
            'nip' => ['required', 'digits:18', 'unique:users'],
            'jabatan' => ['required', 'string', 'max:255'],
            'unit_kerja' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            // KEAMANAN: akun admin tidak boleh dibuat lewat formulir publik (hanya oleh admin).
            'role' => ['required', 'string', 'in:student,instructor'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
            'persetujuan' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.digits' => 'NIP harus terdiri dari 18 digit angka.',
            'nip.unique' => 'NIP ini sudah terdaftar. Silakan masuk, atau hubungi admin bila Anda tidak merasa mendaftar.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'unit_kerja.required' => 'Unit kerja wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.',
            'role.required' => 'Pilih peran Anda.',
            'role.in' => 'Peran yang dipilih tidak tersedia.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.numbers' => 'Password harus mengandung angka.',
            'persetujuan.accepted' => 'Anda perlu menyetujui penggunaan data untuk melanjutkan.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // Validasi otomatis hanya untuk peserta (student) dari unit BPSDM. Akun instruktur
        // selalu menunggu persetujuan admin, karena "unit kerja" diketik bebas oleh pendaftar.
        $role = in_array($data['role'] ?? null, ['student', 'instructor'], true) ? $data['role'] : 'student';
        $isValidated = $role === 'student' && strtoupper(trim($data['unit_kerja'])) === 'BPSDMSULTRA';
        
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'nip' => $data['nip'],
             'jabatan' => $data['jabatan'],
              'unit_kerja' => $data['unit_kerja'],
            // Peran dari formulir, dibatasi student/instructor (lihat validator)
            'role' => $role,
            // Auto-validate if unit_kerja is BPSDM, otherwise wait for admin approval
            'is_validated' => $isValidated,
        ]);
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(\Illuminate\Http\Request $request, $user)
    {
        // If user is validated (e.g., from BPSDM), keep them logged in and redirect to dashboard
        if ($user->is_validated) {
            return redirect($this->redirectTo())
                ->with('success', 'Registrasi berhasil! Selamat datang di sistem LMS.');
        }

        // Logout user karena belum divalidasi
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke login dengan pesan sukses
        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu persetujuan dari admin. Anda akan dapat masuk ke sistem LMS setelah admin memvalidasi akun Anda.');
    }
}
