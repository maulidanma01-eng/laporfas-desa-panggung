<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_renders_expected_dynamic_sidebar_menus(): void
    {
        $roleMenus = [
            'warga' => [
                'path' => '/warga/dashboard',
                'see' => ['Beranda', 'Buat Pengaduan', 'Status Laporan Saya', 'Peta Kerusakan'],
                'dontSee' => ['Master Wilayah', 'Persetujuan &amp; Penanganan', 'Rekap RT'],
            ],
            'rt' => [
                'path' => '/rt/dashboard',
                'see' => ['Dashboard', 'Verifikasi Masuk', 'Data Fasilitas', 'Peta Kerusakan'],
                'dontSee' => ['Master Wilayah', 'Buat Pengaduan', 'Rekap RT'],
            ],
            'kadus' => [
                'path' => '/kadus/dashboard',
                'see' => ['Dashboard', 'Verifikasi Masuk', 'Rekap RT', 'Peta Kerusakan'],
                'dontSee' => ['Master Wilayah', 'Buat Pengaduan', 'Kelola Pengguna'],
            ],
            'kades' => [
                'path' => '/kades/dashboard',
                'see' => ['Dashboard', 'Persetujuan &amp; Penanganan', 'Monitoring Laporan', 'Peta Kerusakan', 'Ekspor'],
                'dontSee' => ['Master Wilayah', 'Buat Pengaduan', 'Rekap RT'],
            ],
            'admin' => [
                'path' => '/admin/dashboard',
                'see' => ['Dashboard', 'Master Wilayah', 'Master Fasilitas', 'Kelola Pengguna', 'Semua Pengaduan', 'Peta Kerusakan', 'Ekspor'],
                'dontSee' => ['Buat Pengaduan', 'Rekap RT'],
            ],
        ];

        foreach ($roleMenus as $role => $config) {
            $user = User::create([
                'name' => "User {$role}",
                'email' => "{$role}_sidebar@example.test",
                'role' => $role,
                'password' => 'password123',
            ]);

            $response = $this->actingAs($user)->get($config['path']);
            $response->assertOk();

            foreach ($config['see'] as $label) {
                $response->assertSee($label, false);
            }

            foreach ($config['dontSee'] as $label) {
                $response->assertDontSee($label, false);
            }
        }
    }

    public function test_admin_master_fasilitas_and_jenis_fasilitas_use_sidebar_layout(): void
    {
        $admin = User::create([
            'name' => 'Admin Desa',
            'email' => 'admin_layout@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $this->actingAs($admin)
            ->get('/admin/fasilitas')
            ->assertOk()
            ->assertSee('Master Fasilitas')
            ->assertSee('Master Wilayah')
            ->assertSee('Logout');

        $this->actingAs($admin)
            ->get('/admin/jenis-fasilitas')
            ->assertOk()
            ->assertSee('Master Jenis Fasilitas')
            ->assertSee('Master Fasilitas')
            ->assertSee('Logout');
    }
}
