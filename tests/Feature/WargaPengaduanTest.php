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
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WargaPengaduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_can_create_pengaduan_with_photo_and_view_status(): void
    {
        Storage::fake('public');

        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I Desa Panggung']);
        $rt01 = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'Ketua RT 01']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'PJU', 'ikon_marker' => 'lightbulb', 'warna_marker' => '#f59e0b']);

        $warga = User::create([
            'name' => 'Warga Satu',
            'email' => 'warga1@example.test',
            'no_hp' => '081234567890',
            'role' => 'warga',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt01->id,
            'password' => 'password123',
        ]);

        $response = $this->actingAs($warga)->post('/warga/pengaduan', [
            'nama_pelapor' => 'Warga Satu',
            'alamat_pelapor' => 'Jl. Desa Panggung RT 01',
            'no_hp_pelapor' => '081234567890',
            'rt_id' => $rt01->id,
            'jenis_fasilitas_id' => $jenis->id,
            'tingkat_keparahan' => 'berat',
            'jumlah_titik' => 3,
            'deskripsi' => 'Lampu PJU di tikungan mati total sejak tiga hari lalu.',
            'foto_kerusakan' => UploadedFile::fake()->createWithContent(
                'pju-rusak.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
            ),
            'foto_tambahan' => [
                UploadedFile::fake()->createWithContent(
                    'pju-rusak-2.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
            ],
            'latitude' => '-3.8123450',
            'longitude' => '114.7654320',
        ]);

        $pengaduan = Pengaduan::firstOrFail();

        $response->assertRedirect("/warga/pengaduan/{$pengaduan->id}");
        $this->assertSame('diterima', $pengaduan->status);
        $this->assertSame(3, $pengaduan->jumlah_titik);
        $this->assertCount(1, $pengaduan->foto_tambahan);
        $this->assertStringStartsWith('LPF-', $pengaduan->kode_tiket);
        Storage::disk('public')->assertExists($pengaduan->foto_kerusakan);
        Storage::disk('public')->assertExists($pengaduan->foto_tambahan[0]);

        $this->actingAs($warga)
            ->get('/warga/pengaduan')
            ->assertOk()
            ->assertSee($pengaduan->kode_tiket);

        $this->actingAs($warga)
            ->get("/warga/pengaduan/{$pengaduan->id}")
            ->assertOk()
            ->assertSee('Laporan Diterima')
            ->assertSee('3 titik')
            ->assertSee('2 foto');

        $this->actingAs($warga)
            ->get('/warga/dashboard')
            ->assertOk()
            ->assertSee($pengaduan->kode_tiket);
    }

    public function test_warga_cannot_view_or_submit_for_another_rt_or_user(): void
    {
        Storage::fake('public');

        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I Desa Panggung']);
        $rt01 = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'Ketua RT 01']);
        $rt02 = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '02', 'nama_ketua_rt' => 'Ketua RT 02']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'Jalan', 'ikon_marker' => 'road', 'warna_marker' => '#475569']);

        $warga1 = User::create([
            'name' => 'Warga RT 01',
            'email' => 'wargart1@example.test',
            'role' => 'warga',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt01->id,
            'password' => 'password123',
        ]);

        $warga2 = User::create([
            'name' => 'Warga RT 02',
            'email' => 'wargart2@example.test',
            'role' => 'warga',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt02->id,
            'password' => 'password123',
        ]);

        $pengaduanWarga2 = Pengaduan::create([
            'kode_tiket' => 'LPF-20261222-TEST',
            'user_id' => $warga2->id,
            'nama_pelapor' => 'Warga RT 02',
            'alamat_pelapor' => 'Jl. RT 02',
            'no_hp_pelapor' => '0811111111',
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt02->id,
            'deskripsi' => 'Jalan berlubang di RT 02.',
            'tingkat_keparahan' => 'sedang',
            'foto_kerusakan' => 'pengaduan/dummy.jpg',
            'latitude' => -3.8100000,
            'longitude' => 114.7600000,
            'status' => 'diterima',
        ]);

        // Warga 1 cannot view Warga 2's pengaduan
        $this->actingAs($warga1)
            ->get("/warga/pengaduan/{$pengaduanWarga2->id}")
            ->assertForbidden();

        // Warga 1 cannot see Warga 2's pengaduan in index
        $this->actingAs($warga1)
            ->get('/warga/pengaduan')
            ->assertOk()
            ->assertDontSee('LPF-20261222-TEST');

        // Warga 1 can see village-wide facilities (even in RT 02) in create form dropdown
        Fasilitas::create([
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt02->id,
            'kode_fasilitas' => 'FAS-LAP-BOL',
            'nama_fasilitas' => 'Lapangan Sepak Bola Desa',
            'alamat_lokasi' => 'Desa Panggung RT 02',
            'kondisi_awal' => 'Baik',
        ]);

        $this->actingAs($warga1)
            ->get('/warga/pengaduan/buat')
            ->assertOk()
            ->assertSee('FAS-LAP-BOL')
            ->assertSee('RT 01')
            ->assertSee('RT 02');

        // Warga 1 cannot submit pengaduan for RT 02
        $this->actingAs($warga1)
            ->post('/warga/pengaduan', [
                'nama_pelapor' => 'Warga RT 01',
                'alamat_pelapor' => 'Jl. RT 01',
                'no_hp_pelapor' => '081234567890',
                'rt_id' => $rt02->id,
                'jenis_fasilitas_id' => $jenis->id,
                'tingkat_keparahan' => 'ringan',
                'deskripsi' => 'Mencoba kirim ke RT lain.',
                'foto_kerusakan' => UploadedFile::fake()->createWithContent(
                    'jalan.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
                'latitude' => '-3.8123450',
                'longitude' => '114.7654320',
            ])
            ->assertSessionHasErrors('rt_id');
    }
}
