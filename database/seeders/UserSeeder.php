<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Semua akun contoh memakai password: password
        User::updateOrCreate(['email' => 'admin@perpus.test'], [
            'name' => 'Administrator', 'password' => 'password', 'role' => User::ROLE_ADMIN,
        ]);
        User::updateOrCreate(['email' => 'petugas@perpus.test'], [
            'name' => 'Petugas Perpustakaan', 'password' => 'password', 'role' => User::ROLE_PETUGAS,
        ]);

        $anggota = [
            ['Andi Saputra', 'andi@perpus.test', '081234567801', 'Jl. Melati No. 1, Pamulang'],
            ['Budi Santoso', 'budi@perpus.test', '081234567802', 'Jl. Mawar No. 2, Pamulang'],
            ['Citra Lestari', 'citra@perpus.test', '081234567803', 'Jl. Anggrek No. 3, Pamulang'],
            ['Deni Pratama', 'deni@perpus.test', '081234567804', 'Jl. Kenanga No. 4, Pamulang'],
            ['Eka Putri', 'eka@perpus.test', '081234567805', 'Jl. Dahlia No. 5, Pamulang'],
        ];

        foreach ($anggota as [$nama, $email, $telp, $alamat]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $nama, 'password' => 'password', 'role' => User::ROLE_ANGGOTA,
            ]);

            Anggota::firstOrCreate(['user_id' => $user->id], [
                'nomor_anggota' => Anggota::nomorBerikutnya(),
                'nama' => $nama,
                'telepon' => $telp,
                'alamat' => $alamat,
                'status' => 'aktif',
                'tgl_daftar' => today(),
            ]);
        }
    }
}
