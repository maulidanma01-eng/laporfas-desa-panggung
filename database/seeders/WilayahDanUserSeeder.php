<?php

namespace Database\Seeders;

use App\Models\Dusun;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Database\Seeder;

class WilayahDanUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dusun = Dusun::updateOrCreate(
            ['kode_dusun' => 'DSN-01'],
            ['nama_dusun' => 'Dusun I Desa Panggung']
        );

        $rt01 = Rt::updateOrCreate(
            ['dusun_id' => $dusun->id, 'nomor_rt' => '01'],
            ['nama_ketua_rt' => 'Ketua RT 01']
        );

        Rt::updateOrCreate(
            ['dusun_id' => $dusun->id, 'nomor_rt' => '02'],
            ['nama_ketua_rt' => 'Ketua RT 02']
        );

        $users = [
            [
                'name' => 'Admin Desa Panggung',
                'email' => 'admin@desapanggung.test',
                'no_hp' => '081234560001',
                'role' => 'admin',
                'dusun_id' => null,
                'rt_id' => null,
                'password' => 'password123',
            ],
            [
                'name' => 'Kepala Desa Panggung',
                'email' => 'kades@desapanggung.test',
                'no_hp' => '081234560002',
                'role' => 'kades',
                'dusun_id' => null,
                'rt_id' => null,
                'password' => 'password123',
            ],
            [
                'name' => 'Kepala Dusun I',
                'email' => 'kadus@desapanggung.test',
                'no_hp' => '081234560003',
                'role' => 'kadus',
                'dusun_id' => $dusun->id,
                'rt_id' => null,
                'password' => 'password123',
            ],
            [
                'name' => 'Ketua RT 01',
                'email' => 'rt01@desapanggung.test',
                'no_hp' => '081234560004',
                'role' => 'rt',
                'dusun_id' => $dusun->id,
                'rt_id' => $rt01->id,
                'password' => 'password123',
            ],
            [
                'name' => 'Warga Desa Panggung',
                'email' => 'warga@desapanggung.test',
                'no_hp' => '081234560005',
                'role' => 'warga',
                'dusun_id' => $dusun->id,
                'rt_id' => $rt01->id,
                'password' => 'password123',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
