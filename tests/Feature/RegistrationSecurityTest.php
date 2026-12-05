<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function daftar(array $data = [])
    {
        return $this->post('/register', array_merge([
            'name' => 'Peserta Uji',
            'nip' => '199001012020011001',
            'email' => 'peserta@contoh.test',
            'jabatan' => 'Analis',
            'unit_kerja' => 'Dinas Kominfo',
            'role' => 'student',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'persetujuan' => '1',
        ], $data));
    }

    public function test_visitors_cannot_register_as_admin(): void
    {
        $this->daftar(['role' => 'admin', 'unit_kerja' => 'bpsdmsultra'])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['role' => 'admin']);
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_instructors_always_wait_for_admin_approval(): void
    {
        $this->daftar(['role' => 'instructor', 'unit_kerja' => 'BPSDMSULTRA'])->assertRedirect(route('login'));

        $user = User::where('email', 'peserta@contoh.test')->sole();
        $this->assertSame('instructor', $user->role);
        $this->assertFalse((bool) $user->is_validated);
        $this->assertGuest();
    }

    public function test_bpsdm_students_are_still_validated_automatically(): void
    {
        $this->daftar(['unit_kerja' => 'BPSDMSULTRA'])->assertRedirect(route('student.dashboard'));

        $this->assertTrue((bool) User::where('email', 'peserta@contoh.test')->sole()->is_validated);
        $this->assertAuthenticated();
    }

    public function test_other_students_wait_for_admin_approval(): void
    {
        $this->daftar()->assertRedirect(route('login'));

        $this->assertFalse((bool) User::where('email', 'peserta@contoh.test')->sole()->is_validated);
        $this->assertGuest();
    }
}
