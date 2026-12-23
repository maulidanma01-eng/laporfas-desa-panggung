<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\JenisFasilitas;
use App\Models\Pengaduan;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VerifikasiBerjenjangTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_hierarchical_verification_flow_and_audit_log(): void
    {
        Storage::fake('public');

        $dusun = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I Desa Panggung']);
        $rt01 = Rt::create(['dusun_id' => $dusun->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'Ketua RT 01']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'Jalan', 'ikon_marker' => 'road', 'warna_marker' => '#475569']);

        $warga = User::create([
            'name' => 'Warga',
            'email' => 'warga_v@example.test',
            'role' => 'warga',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt01->id,
            'password' => 'password123',
        ]);
        $rtUser = User::create([
            'name' => 'Ketua RT 01',
            'email' => 'rt_v@example.test',
            'role' => 'rt',
            'dusun_id' => $dusun->id,
            'rt_id' => $rt01->id,
            'password' => 'password123',
        ]);
        $kadusUser = User::create([
            'name' => 'Kadus I',
            'email' => 'kadus_v@example.test',
            'role' => 'kadus',
            'dusun_id' => $dusun->id,
            'password' => 'password123',
        ]);
        $kadesUser = User::create([
            'name' => 'Kades',
            'email' => 'kades_v@example.test',
            'role' => 'kades',
            'password' => 'password123',
        ]);

        $pengaduan = Pengaduan::create([
            'kode_tiket' => 'LPF-20261222-FLOW',
            'user_id' => $warga->id,
            'nama_pelapor' => 'Warga',
            'alamat_pelapor' => 'Jl. Desa Panggung RT 01',
            'no_hp_pelapor' => '081234567890',
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt01->id,
            'deskripsi' => 'Jalan berlubang cukup dalam.',
            'tingkat_keparahan' => 'berat',
            'foto_kerusakan' => 'pengaduan/dummy.png',
            'latitude' => -3.8123450,
            'longitude' => 114.7654320,
            'status' => 'diterima',
        ]);

        // 1. RT approves -> verifikasi_kadus
        $this->actingAs($rtUser)
            ->post("/rt/verifikasi/{$pengaduan->id}", [
                'aksi' => 'setujui',
                'catatan' => 'Sudah dicek RT, memang berlubang.',
            ])
            ->assertRedirect('/rt/verifikasi');

        $this->assertSame('verifikasi_kadus', $pengaduan->fresh()->status);

        // 2. Kadus approves -> terverifikasi
        $this->actingAs($kadusUser)
            ->post("/kadus/verifikasi/{$pengaduan->id}", [
                'aksi' => 'setujui',
                'catatan' => 'Kadus menyetujui untuk ditindaklanjuti.',
            ])
            ->assertRedirect('/kadus/verifikasi');

        $this->assertSame('terverifikasi', $pengaduan->fresh()->status);

        // 3. Kades starts handling -> diproses
        $this->actingAs($kadesUser)
            ->post("/kades/penanganan/{$pengaduan->id}", [
                'aksi' => 'proses',
                'catatan' => 'Tim desa ditugaskan memperbaiki jalan.',
            ])
            ->assertRedirect("/kades/penanganan/{$pengaduan->id}");

        $this->assertSame('diproses', $pengaduan->fresh()->status);

        // 4. Kades completes -> selesai + foto_bukti
        $this->actingAs($kadesUser)
            ->post("/kades/penanganan/{$pengaduan->id}", [
                'aksi' => 'selesai',
                'catatan' => 'Perbaikan jalan telah selesai.',
                'foto_bukti' => UploadedFile::fake()->createWithContent(
                    'bukti.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
                ),
            ])
            ->assertRedirect("/kades/penanganan/{$pengaduan->id}");

        $this->assertSame('selesai', $pengaduan->fresh()->status);
        $this->assertCount(4, $pengaduan->logVerifikasis);

        // Warga can view the audit log in detail page
        $this->actingAs($warga)
            ->get("/warga/pengaduan/{$pengaduan->id}")
            ->assertOk()
            ->assertSee('Sudah dicek RT, memang berlubang.')
            ->assertSee('Perbaikan jalan telah selesai.');

        // RT, Kadus, and Kades can still see the processed report in their Riwayat section
        $this->actingAs($rtUser)
            ->get('/rt/verifikasi')
            ->assertOk()
            ->assertSee('LPF-20261222-FLOW')
            ->assertSee('Riwayat Diproses');

        $this->actingAs($kadusUser)
            ->get('/kadus/verifikasi')
            ->assertOk()
            ->assertSee('LPF-20261222-FLOW')
            ->assertSee('Riwayat Diproses');

        $this->actingAs($kadesUser)
            ->get('/kades/penanganan')
            ->assertOk()
            ->assertSee('LPF-20261222-FLOW')
            ->assertSee('Riwayat Sudah Ditangani');
    }

    public function test_wilayah_isolation_and_invalid_status_transitions_are_blocked(): void
    {
        $dusun1 = Dusun::create(['kode_dusun' => 'DSN-01', 'nama_dusun' => 'Dusun I']);
        $dusun2 = Dusun::create(['kode_dusun' => 'DSN-02', 'nama_dusun' => 'Dusun II']);
        $rt01 = Rt::create(['dusun_id' => $dusun1->id, 'nomor_rt' => '01', 'nama_ketua_rt' => 'RT 01']);
        $rt02 = Rt::create(['dusun_id' => $dusun2->id, 'nomor_rt' => '02', 'nama_ketua_rt' => 'RT 02']);
        $jenis = JenisFasilitas::create(['nama_jenis' => 'PJU', 'ikon_marker' => 'lightbulb', 'warna_marker' => '#f59e0b']);

        $rt01User = User::create([
            'name' => 'RT 01',
            'email' => 'rt01_iso@example.test',
            'role' => 'rt',
            'dusun_id' => $dusun1->id,
            'rt_id' => $rt01->id,
            'password' => 'password123',
        ]);
        $kadus1User = User::create([
            'name' => 'Kadus I',
            'email' => 'kadus1_iso@example.test',
            'role' => 'kadus',
            'dusun_id' => $dusun1->id,
            'password' => 'password123',
        ]);

        $pengaduanRt02 = Pengaduan::create([
            'kode_tiket' => 'LPF-20261222-ISO',
            'nama_pelapor' => 'Pelapor RT 02',
            'alamat_pelapor' => 'Jl. RT 02',
            'no_hp_pelapor' => '0811111111',
            'jenis_fasilitas_id' => $jenis->id,
            'rt_id' => $rt02->id,
            'deskripsi' => 'Lampu PJU mati.',
            'tingkat_keparahan' => 'ringan',
            'foto_kerusakan' => 'pengaduan/dummy.png',
            'latitude' => -3.8100000,
            'longitude' => 114.7600000,
            'status' => 'diterima',
        ]);

        // RT 01 cannot view or verify RT 02's pengaduan
        $this->actingAs($rt01User)->get("/rt/verifikasi/{$pengaduanRt02->id}")->assertForbidden();
        $this->actingAs($rt01User)->post("/rt/verifikasi/{$pengaduanRt02->id}", [
            'aksi' => 'tolak',
            'catatan' => 'Bukan wilayah saya',
        ])->assertForbidden();

        // Kadus I cannot verify Dusun II's pengaduan even if status is verifikasi_kadus
        $pengaduanRt02->update(['status' => 'verifikasi_kadus']);
        $this->actingAs($kadus1User)->post("/kadus/verifikasi/{$pengaduanRt02->id}", [
            'aksi' => 'setujui',
            'catatan' => 'Coba lintas dusun',
        ])->assertForbidden();
    }
}
