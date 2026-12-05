<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthFormsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function peserta(array $attrs = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'student',
            'is_validated' => true,
            'nip' => '199001012020011001',
            'email' => 'peserta@contoh.test',
            'password' => bcrypt('rahasia123'),
        ], $attrs));
    }

    public function test_login_and_register_pages_render_in_indonesian(): void
    {
        $this->get('/login')->assertOk()->assertSee('NIP atau Email')->assertSee('Lupa password?');
        $this->get('/register')->assertOk()->assertSee('Data ASN')->assertSee('Saya menyetujui');
        $this->get(route('password.request'))->assertOk()->assertSee('Lupa Password');
    }

    public function test_user_can_log_in_with_nip_or_email(): void
    {
        $this->peserta();

        $this->post('/login', ['login' => '19900101 202001 1 001', 'password' => 'rahasia123'])
            ->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();

        auth()->logout();
        $this->post('/login', ['login' => 'peserta@contoh.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_wrong_credentials_show_an_indonesian_message(): void
    {
        $this->peserta();

        $this->from('/login')->post('/login', ['login' => '199001012020011001', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['login' => 'NIP/email atau password tidak sesuai. Periksa kembali lalu coba lagi.']);
        $this->assertGuest();
    }

    public function test_unvalidated_accounts_cannot_log_in(): void
    {
        $this->peserta(['is_validated' => false]);

        $this->post('/login', ['login' => 'peserta@contoh.test', 'password' => 'rahasia123'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
        $this->assertGuest();
    }

    /**
     * @return array<string, string>
     */
    private function formulir(array $data = []): array
    {
        return array_merge([
            'name' => '  Andi Pratama ',
            'nip' => '19900101 202001 1 002',
            'jabatan' => 'Analis Kebijakan',
            'unit_kerja' => 'Dinas Kominfo',
            'email' => 'Andi@Contoh.test',
            'role' => 'student',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'persetujuan' => '1',
        ], $data);
    }

    public function test_registration_normalises_nip_and_waits_for_approval(): void
    {
        $this->post('/register', $this->formulir())->assertRedirect(route('login'))->assertSessionHas('success');

        $user = User::sole();
        $this->assertSame('199001012020011002', $user->nip);
        $this->assertSame('Andi Pratama', $user->name);
        $this->assertSame('andi@contoh.test', $user->email);
        $this->assertFalse((bool) $user->is_validated);
    }

    public function test_registration_rules(): void
    {
        $this->post('/register', $this->formulir(['nip' => '12345']))
            ->assertSessionHasErrors(['nip' => 'NIP harus terdiri dari 18 digit angka.']);

        $this->post('/register', $this->formulir(['persetujuan' => null]))
            ->assertSessionHasErrors('persetujuan');

        $this->post('/register', $this->formulir(['password' => 'hanyahuruf', 'password_confirmation' => 'hanyahuruf']))
            ->assertSessionHasErrors('password');

        $this->post('/register', $this->formulir(['password_confirmation' => 'beda12345']))
            ->assertSessionHasErrors(['password' => 'Konfirmasi password tidak sama.']);

        $this->assertSame(0, User::count());
    }

    public function test_forgot_password_does_not_reveal_which_emails_exist(): void
    {
        Notification::fake();
        $user = $this->peserta();

        $terdaftar = $this->from(route('password.request'))->post(route('password.email'), ['email' => 'peserta@contoh.test']);
        $tidak = $this->from(route('password.request'))->post(route('password.email'), ['email' => 'tidak.ada@contoh.test']);

        $terdaftar->assertSessionHas('status');
        $tidak->assertSessionHas('status', session('status'));
        $tidak->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_password_reset_does_not_log_in_unvalidated_accounts(): void
    {
        $user = $this->peserta(['is_validated' => false]);
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'peserta@contoh.test',
            'password' => 'passwordbaru1',
            'password_confirmation' => 'passwordbaru1',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $this->assertGuest();
        $this->assertTrue(Hash::check('passwordbaru1', $user->fresh()->password));
    }
}
