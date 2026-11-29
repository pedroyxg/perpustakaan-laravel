<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        if (Peminjaman::exists()) {
            return;
        }

        $petugas = User::where('role', User::ROLE_PETUGAS)->first();
        $anggota = Anggota::orderBy('id')->get();
        $buku = Buku::orderBy('id')->get();

        // [indeks anggota, indeks buku, hari lalu saat pinjam, sudah kembali? (hari lalu) atau null]
        $contoh = [
            [0, 0, 20, 10],   // dikembalikan terlambat (kembali 10 hari lalu, tempo 13 hari lalu -> denda)
            [1, 4, 5, 2],     // dikembalikan tepat waktu
            [2, 1, 3, null],  // masih dipinjam
            [3, 2, 14, null], // terlambat (tempo 7 hari lalu)
            [0, 8, 2, null],  // masih dipinjam
        ];

        foreach ($contoh as [$a, $b, $hariPinjam, $hariKembali]) {
            $tglPinjam = today()->subDays($hariPinjam);
            $tempo = $tglPinjam->copy()->addDays(config('perpustakaan.lama_pinjam'));
            $kembali = $hariKembali !== null ? today()->subDays($hariKembali) : null;

            Peminjaman::create([
                'anggota_id' => $anggota[$a]->id,
                'buku_id' => $buku[$b]->id,
                'petugas_id' => $petugas?->id,
                'tgl_pinjam' => $tglPinjam,
                'tgl_jatuh_tempo' => $tempo,
                'tgl_kembali' => $kembali,
                'denda' => $kembali ? Peminjaman::hitungDenda($tempo, $kembali) : 0,
                'status' => $kembali ? 'dikembalikan' : 'dipinjam',
            ]);

            // Stok berkurang untuk buku yang masih dipinjam
            if (! $kembali) {
                $buku[$b]->decrement('stok');
            }
        }
    }
}
