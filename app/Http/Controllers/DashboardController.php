<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isStaf()) {
            $stat = [
                'buku' => Buku::count(),
                'eksemplar' => (int) Buku::sum('stok'),
                'anggota' => Anggota::where('status', 'aktif')->count(),
                'dipinjam' => Peminjaman::aktif()->count(),
                'terlambat' => Peminjaman::terlambat()->count(),
                'denda' => (int) Peminjaman::sum('denda'),
            ];

            $terbaru = Peminjaman::with(['anggota', 'buku'])->latest('id')->limit(5)->get();
            $terlambat = Peminjaman::with(['anggota', 'buku'])->terlambat()
                ->orderBy('tgl_jatuh_tempo')->limit(5)->get();

            return view('dashboard.staf', compact('stat', 'terbaru', 'terlambat'));
        }

        $anggota = $user->anggota;
        $aktif = $anggota
            ? $anggota->peminjamans()->with('buku')->aktif()->orderBy('tgl_jatuh_tempo')->get()
            : collect();
        $totalDenda = $anggota ? (int) $anggota->peminjamans()->sum('denda') : 0;
        $dendaBerjalan = $aktif->sum(fn ($p) => $p->dendaSaatIni());

        return view('dashboard.anggota', compact('anggota', 'aktif', 'totalDenda', 'dendaBerjalan'));
    }
}
