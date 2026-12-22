<?php

namespace App\Policies;

use App\Models\Pengaduan;
use App\Models\User;

class PengaduanPolicy
{
    public function viewAsRt(User $user, Pengaduan $pengaduan): bool
    {
        return $user->role === 'rt'
            && $user->rt_id !== null
            && $pengaduan->rt_id === $user->rt_id;
    }

    public function verifyAsRt(User $user, Pengaduan $pengaduan): bool
    {
        return $this->viewAsRt($user, $pengaduan)
            && in_array($pengaduan->status, ['diterima', 'verifikasi_rt'], true);
    }

    public function viewAsKadus(User $user, Pengaduan $pengaduan): bool
    {
        $pengaduan->loadMissing('rt');

        return $user->role === 'kadus'
            && $user->dusun_id !== null
            && $pengaduan->rt?->dusun_id === $user->dusun_id;
    }

    public function verifyAsKadus(User $user, Pengaduan $pengaduan): bool
    {
        return $this->viewAsKadus($user, $pengaduan)
            && $pengaduan->status === 'verifikasi_kadus';
    }

    public function handleAsKades(User $user, Pengaduan $pengaduan): bool
    {
        return $user->role === 'kades'
            && in_array($pengaduan->status, ['terverifikasi', 'diproses'], true);
    }
}
