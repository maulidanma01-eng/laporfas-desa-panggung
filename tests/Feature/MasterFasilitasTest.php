<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\Fasilitas;
use App\Models\JenisFasilitas;
use App\Models\Rt;
use App\Models\User;
use Database\Seeders\JenisFasilitasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MasterFasilitasTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_master_fasilitas(): void
    {
        $warga = User::create([
            'name' => 'Warga',
            'email' => 'warga@example.test',
            'role' => 'warga',
            'password' => 'password123',
        ]);

        $this->actingAs($warga)->get('/admin/jenis-fasilitas')->assertForbidden();
        $this->actingAs($warga)->get('/admin/fasilitas')->assertForbidden();
    }

    public function test_admin_can_crud_jenis_fasilitas_and_fasilitas(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I Desa Panggung']);
        $rt = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'Ketua RT 01']);

        // Create Jenis Fasilitas
        $this->actingAs($admin)
            ->post('/admin/jenis-fasilitas', [
                'nama_jenis' => 'PJU',
                'ikon_marker' => 'lightbulb',
                'warna_marker' => '#f59e0b',
            ])
            ->assertRedirect('/admin/jenis-fasilitas');

        $jenis = JenisFasilitas::where('nama_jenis', 'PJU')->firstOrFail();

        // Create Fasilitas
        $this->actingAs($admin)
            ->post('/admin/fasilitas', [
                'jenis_fasilitas_id' => $jenis->id,
                'rt_id' => $rt->id,
                'kode_fasilitas' => 'FAS-PJU-001',
                'nama_fasilitas' => 'PJU Simpang RT 01',
                'alamat_lokasi' => 'Jl. Utama Desa Panggung',
                'latitude' => '-3.7600218',
                'longitude' => '114.7669410',
                'kondisi_awal' => 'Baik',
            ])
            ->assertRedirect('/admin/fasilitas');

        $fasilitas = Fasilitas::where('kode_fasilitas', 'FAS-PJU-001')->firstOrFail();

        // Update Fasilitas
        $this->actingAs($admin)
            ->put("/admin/fasilitas/{$fasilitas->id}", [
                'jenis_fasilitas_id' => $jenis->id,
                'rt_id' => $rt->id,
                'kode_fasilitas' => 'FAS-PJU-001',
                'nama_fasilitas' => 'PJU Simpang RT 01 Updated',
                'alamat_lokasi' => 'Jl. Utama Desa Panggung',
                'latitude' => '-3.7600218',
                'longitude' => '114.7669410',
                'kondisi_awal' => 'Rusak Ringan',
            ])
            ->assertRedirect('/admin/fasilitas');

        $this->assertDatabaseHas('fasilitas', [
            'id' => $fasilitas->id,
            'nama_fasilitas' => 'PJU Simpang RT 01 Updated',
            'kondisi_awal' => 'Rusak Ringan',
        ]);

        // Delete Fasilitas
        $this->actingAs($admin)
            ->delete("/admin/fasilitas/{$fasilitas->id}")
            ->assertRedirect('/admin/fasilitas');

        $this->assertDatabaseMissing('fasilitas', ['id' => $fasilitas->id]);
    }

    public function test_admin_can_import_fasilitas_from_csv(): void
    {
        $this->seed(JenisFasilitasSeeder::class);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I Desa Panggung']);
        Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'Ketua RT 01']);

        $csvContent = implode("\n", [
            'kode_fasilitas;nama_fasilitas;jenis_fasilitas;nomor_rt;kode_dusun;alamat_lokasi;latitude;longitude;kondisi_awal',
            'FAS-JLN-001;Jalan Poros RT 01;Jalan;01;DSN-01;Jl. Poros Desa;-3.8100000;114.7600000;Baik',
            'FAS-AIR-001;Pipa Air Bersih RT 01;Jaringan Pipa Air Umum;01;DSN-01;Gg. Sumber Air;;;Rusak Ringan',
        ]);

        $file = UploadedFile::fake()->createWithContent('fasilitas.csv', $csvContent);

        $this->actingAs($admin)
            ->post('/admin/fasilitas/import', ['file' => $file])
            ->assertRedirect('/admin/fasilitas')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('fasilitas', ['kode_fasilitas' => 'FAS-JLN-001', 'nama_fasilitas' => 'Jalan Poros RT 01']);
        $this->assertDatabaseHas('fasilitas', ['kode_fasilitas' => 'FAS-AIR-001', 'kondisi_awal' => 'Rusak Ringan']);
    }
}
