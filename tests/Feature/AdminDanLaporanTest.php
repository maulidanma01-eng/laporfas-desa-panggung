<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDanLaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_users_with_wilayah_consistency_validation(): void
    {
        $dusun1 = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I']);
        $dusun2 = Dusun::create(['kode_dusun' => 'DSN-02', 'nama_dusun' => 'Dusun II']);
        $rt01 = Rt::create(['dusun_id' => $dusun1->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'RT 01']);
        $rt02 = Rt::create(['dusun_id' => $dusun2->id, 'nomor_rt' => '02', 'nama_ketua_rt' => 'RT 02']);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin_u@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        // Mismatch dusun and RT for warga should fail validation
        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Warga Salah',
                'email' => 'salah@example.test',
                'role' => 'warga',
                'dusun_id' => $dusun1->id,
                'rt_id' => $rt02->id,
                'password' => 'password123',
            ])
            ->assertSessionHasErrors('rt_id');

        // Valid RT user creation
        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Ketua RT 01',
                'email' => 'rt01_new@example.test',
                'role' => 'rt',
                'dusun_id' => $dusun1->id,
                'rt_id' => $rt01->id,
                'password' => 'password123',
            ])
            ->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'rt01_new@example.test',
            'role' => 'rt',
            'dusun_id' => $dusun1->id,
            'rt_id' => $rt01->id,
        ]);
    }

    public function test_admin_can_crud_wilayah_with_relation_protection(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin_w@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $this->actingAs($admin)
            ->post('/admin/wilayah/dusun', [
                'kode_dusun' => 'DSN-99',
                'nama_dusun' => 'Dusun Uji',
            ])
            ->assertRedirect('/admin/wilayah');

        $dusun = Dusun::where('kode_dusun', 'DSN-99')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/wilayah/rt', [
                'dusun_id' => $dusun->id,
                'nomor_rt' => '05',
                'nama_ketua_rt' => 'Ketua RT 05',
            ])
            ->assertRedirect('/admin/wilayah');

        // Deleting dusun with RT must be blocked
        $this->actingAs($admin)
            ->delete("/admin/wilayah/dusun/{$dusun->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('dusuns', ['id' => $dusun->id]);
    }

    public function test_admin_and_kades_can_access_laporan_and_export_csv_and_print(): void
    {
        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I']);
        $rt = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'RT 01']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'PJU', 'ikon_marker' => 'lightbulb', 'warna_marker' => '#f59e0b']);

        Pengaduan::create([
            'kode_tiket' => 'LPF-20261222-EXP',
            'nama_pelapor' => 'Pelapor Ekspor',
            'alamat_pelapor' => 'Jl. Desa',
            'no_hp_pelapor' => '081234567890',
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt->id,
            'deskripsi' => 'Lampu PJU padam.',
            'tingkat_keparahan' => 'sedang',
            'foto_kerusakan' => 'pengaduan/dummy.png',
            'latitude' => -3.8123450,
            'longitude' => 114.7654320,
            'status' => 'terverifikasi',
        ]);

        $kades = User::create([
            'name' => 'Kades',
            'email' => 'kades_exp@example.test',
            'role' => 'kades',
            'password' => 'password123',
        ]);

        $warga = User::create([
            'name' => 'Warga',
            'email' => 'warga_exp@example.test',
            'role' => 'warga',
            'password' => 'password123',
        ]);

        $this->actingAs($warga)->get('/laporan')->assertForbidden();

        $this->actingAs($kades)
            ->get('/laporan')
            ->assertOk()
            ->assertSee('LPF-20261222-EXP');

        $csvResponse = $this->actingAs($kades)->get('/laporan/csv');
        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('Content-Type'));
        $this->assertStringContainsString('LPF-20261222-EXP', $csvResponse->streamedContent());

        $this->actingAs($kades)
            ->get('/laporan/cetak')
            ->assertOk()
            ->assertSee('Pemerintah Desa Panggung')
            ->assertSee('LPF-20261222-EXP');
    }
}
