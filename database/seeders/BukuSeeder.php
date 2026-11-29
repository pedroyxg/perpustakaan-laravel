<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            ['BK001', 'Pemrograman Web dengan PHP dan MySQL', 'Budi Raharjo', 'Informatika', 2021, 'Teknologi', 'A1', 5],
            ['BK002', 'Belajar Laravel untuk Pemula', 'Rizky Pratama', 'Elex Media', 2023, 'Teknologi', 'A1', 4],
            ['BK003', 'Basis Data: Konsep dan Implementasi', 'Abdul Kadir', 'Andi Offset', 2019, 'Teknologi', 'A2', 3],
            ['BK004', 'Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 2020, 'Teknologi', 'A2', 3],
            ['BK005', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Novel', 'B1', 4],
            ['BK006', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, 'Novel', 'B1', 2],
            ['BK007', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 'Novel', 'B2', 3],
            ['BK008', 'Sejarah Indonesia Modern', 'M.C. Ricklefs', 'Serambi', 2008, 'Sejarah', 'C1', 2],
            ['BK009', 'Atomic Habits', 'James Clear', 'Gramedia', 2019, 'Pengembangan Diri', 'D1', 4],
            ['BK010', 'Matematika Diskrit', 'Rinaldi Munir', 'Informatika', 2016, 'Matematika', 'E1', 3],
            ['BK011', 'Kalkulus Jilid 1', 'Purcell', 'Erlangga', 2010, 'Matematika', 'E1', 2],
            ['BK012', 'Jaringan Komputer', 'Andrew S. Tanenbaum', 'Pearson', 2012, 'Teknologi', 'A3', 3],
        ];

        foreach ($buku as [$kode, $judul, $pengarang, $penerbit, $tahun, $kategori, $rak, $stok]) {
            Buku::updateOrCreate(['kode' => $kode], [
                'judul' => $judul, 'pengarang' => $pengarang, 'penerbit' => $penerbit,
                'tahun_terbit' => $tahun, 'kategori' => $kategori, 'rak' => $rak, 'stok' => $stok,
            ]);
        }
    }
}
