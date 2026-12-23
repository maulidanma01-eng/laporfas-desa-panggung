<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\Fasilitas;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PetaLeafletTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_picker_renders_on_pengaduan_create_and_fasilitas_forms(): void
    {
        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I']);
        $rt = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'RT 01']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'PJU', 'ikon_marker' => 'lightbulb', 'warna_marker' => '#f59e0b']);
        $fasilitas = Fasilitas::create([
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt->id,
            'kode_fasilitas' => 'FAS-PJU-01',
            'nama_fasilitas' => 'PJU Utama',
            'alamat_lokasi' => 'Jl. Utama',
            'latitude' => -3.7600218,
            'longitude' => 114.7669410,
            'kondisi_awal' => 'Baik',
        ]);

        $warga = User::create([
            'name' => 'Warga',
            'email' => 'warga_map@example.test',
            'role' => 'warga',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt->id,
            'password' => 'password123',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin_map@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $this->actingAs($warga)
            ->get('/warga/pengaduan/buat')
            ->assertOk()
            ->assertSee('leaflet.js', false)
            ->assertSee('maxBoundsViscosity')
            ->assertSee('Reset Pin ke Desa Panggung');

        $this->actingAs($admin)
            ->get('/admin/fasilitas/create')
            ->assertOk()
            ->assertSee('leaflet.js', false);

        $this->actingAs($admin)
            ->get("/admin/fasilitas/{$fasilitas->id}/edit")
            ->assertOk()
            ->assertSee('leaflet.js', false)
            ->assertSee('-3.7600218');
    }

    public function test_all_roles_can_access_peta_kerusakan_with_markers_and_filters(): void
    {
        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I']);
        $rt = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'RT 01']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'Jembatan', 'ikon_marker' => 'bridge', 'warna_marker' => '#b45309']);

        Fasilitas::create([
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt->id,
            'kode_fasilitas' => 'FAS-JMB-01',
            'nama_fasilitas' => 'Jembatan Desa',
            'alamat_lokasi' => 'Jl. Jembatan',
            'latitude' => -3.8110000,
            'longitude' => 114.7610000,
            'kondisi_awal' => 'Baik',
        ]);

        Pengaduan::create([
            'kode_tiket' => 'LPF-20261222-MAP',
            'nama_pelapor' => 'Warga',
            'alamat_pelapor' => 'Jl. Desa',
            'no_hp_pelapor' => '081234567890',
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt->id,
            'deskripsi' => 'Papan jembatan lapuk.',
            'tingkat_keparahan' => 'sedang',
            'foto_kerusakan' => 'pengaduan/dummy.png',
            'latitude' => -3.8120000,
            'longitude' => 114.7620000,
            'status' => 'terverifikasi',
        ]);

        foreach (['warga', 'rt', 'kadus', 'kades', 'admin'] as $role) {
            $user = User::create([
                'name' => "User {$role}",
                'email' => "{$role}_peta@example.test",
                'role' => $role,
                'dusun_id' => $dusun->id,
                'rt_id' => $rt->id,
                'password' => 'password123',
            ]);

            $this->actingAs($user)
                ->get('/peta-kerusakan')
                ->assertOk()
                ->assertSee('FAS-JMB-01')
                ->assertSee('LPF-20261222-MAP')
                ->assertSee('Jenis Fasilitas')
                ->assertSee('Status Laporan');
        }
    }

    public function test_out_of_bounds_coordinates_are_rejected_for_fasilitas_and_pengaduan(): void
    {
        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I']);
        $rt = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'RT 01']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'PJU', 'ikon_marker' => 'lightbulb', 'warna_marker' => '#f59e0b']);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin_bounds@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $warga = User::create([
            'name' => 'Warga',
            'email' => 'warga_bounds@example.test',
            'role' => 'warga',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt->id,
            'password' => 'password123',
        ]);

        // Coordinates outside Desa Panggung (e.g. -3.816, 114.793) should fail validation
        $this->actingAs($admin)
            ->post('/admin/fasilitas', [
                'jenis_fasilitas_id' => $jenis->id,
                'rt_id' => $rt->id,
                'kode_fasilitas' => 'FAS-OUT-01',
                'nama_fasilitas' => 'PJU Luar Desa',
                'alamat_lokasi' => 'Luar Desa',
                'latitude' => '-3.8160000',
                'longitude' => '114.7930000',
                'kondisi_awal' => 'Baik',
            ])
            ->assertSessionHasErrors(['latitude', 'longitude']);

        $this->actingAs($warga)
            ->post('/warga/pengaduan', [
                'nama_pelapor' => 'Warga',
                'alamat_pelapor' => 'Jl. Desa',
                'no_hp_pelapor' => '081234567890',
                'rt_id' => $rt->id,
                'jenis_fasilitas_id' => $jenis->id,
                'tingkat_keparahan' => 'sedang',
                'deskripsi' => 'Mencoba koordinat di luar batas wilayah desa.',
                'foto_kerusakan' => UploadedFile::fake()->createWithContent(
                    'out.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
                'latitude' => '-3.8160000',
                'longitude' => '114.7930000',
            ])
            ->assertSessionHasErrors(['latitude', 'longitude']);
    }
}
