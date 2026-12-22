<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_are_redirected_to_their_role_dashboard_after_login(): void
    {
        $dusun = Dusun::create([
            'kode_dusun' => 'DSN-01',
            'nama_dusun' => 'Dusun I Desa Panggung',
        ]);
        $rt = Rt::create([
            'dusun_id' => $dusun->id,
            'nomor_rt' => '01',
            'nama_ketua_rt' => 'Ketua RT 01',
        ]);

        $cases = [
            'warga' => '/warga/dashboard',
            'rt' => '/rt/dashboard',
            'kadus' => '/kadus/dashboard',
            'kades' => '/kades/dashboard',
            'admin' => '/admin/dashboard',
        ];

        foreach ($cases as $role => $expectedPath) {
            $user = User::create([
                'name' => "User {$role}",
                'email' => "{$role}@example.test",
                'role' => $role,
                'dusun_id' => $dusun->id,
                'rt_id' => $rt->id,
                'password' => 'password123',
            ]);

            $response = $this->post('/login', [
                'email' => $user->email,
                'password' => 'password123',
            ]);

            $response->assertRedirect($expectedPath);
            $this->assertAuthenticatedAs($user);

            $this->get($expectedPath)
                ->assertOk()
                ->assertSee($role)
                ->assertSee('Logout');

            $this->post('/logout')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_role_middleware_forbids_access_to_other_role_dashboards(): void
    {
        $warga = User::create([
            'name' => 'Warga',
            'email' => 'warga@example.test',
            'role' => 'warga',
            'password' => 'password123',
        ]);

        $this->actingAs($warga)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }
}
