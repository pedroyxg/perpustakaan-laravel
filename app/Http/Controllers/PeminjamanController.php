<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->when($request->status === 'dipinjam', fn ($q) => $q->aktif())
            ->when($request->status === 'terlambat', fn ($q) => $q->terlambat())
            ->when($request->status === 'dikembalikan', fn ($q) => $q->where('status', 'dikembalikan'))
            ->when($request->q, function ($query, $kata) {
                $query->where(function ($w) use ($kata) {
                    $w->whereHas('anggota', fn ($a) => $a->where('nama', 'like', "%{$kata}%")
                        ->orWhere('nomor_anggota', 'like', "%{$kata}%"))
                        ->orWhereHas('buku', fn ($b) => $b->where('judul', 'like', "%{$kata}%")
                            ->orWhere('kode', 'like', "%{$kata}%"));
                });
            })
            ->latest('id')->paginate(10)->withQueryString();

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('peminjaman.create', [
            'anggota' => Anggota::where('status', 'aktif')->orderBy('nama')->get(),
            'buku' => Buku::where('stok', '>', 0)->orderBy('judul')->get(),
            'lamaDefault' => config('perpustakaan.lama_pinjam'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'anggota_id' => ['required', Rule::exists('anggotas', 'id')],
            'buku_id' => ['required', Rule::exists('bukus', 'id')],
            'tgl_pinjam' => ['required', 'date', 'before_or_equal:today'],
            'lama' => ['required', 'integer', 'between:1,30'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request) {
            // Kunci baris buku agar stok tidak minus saat ada transaksi bersamaan
            $buku = Buku::lockForUpdate()->findOrFail($data['buku_id']);
            $anggota = Anggota::findOrFail($data['anggota_id']);

            if (! $anggota->isAktif()) {
                throw ValidationException::withMessages(['anggota_id' => 'Anggota ini berstatus nonaktif.']);
            }
            if ($buku->stok < 1) {
                throw ValidationException::withMessages(['buku_id' => 'Stok buku ini sedang habis.']);
            }
            if ($anggota->peminjamans()->terlambat()->exists()) {
                throw ValidationException::withMessages(['anggota_id' => 'Anggota masih memiliki pinjaman yang terlambat dikembalikan.']);
            }
            if ($anggota->peminjamans()->aktif()->count() >= config('perpustakaan.maks_pinjam')) {
                throw ValidationException::withMessages(['anggota_id' => 'Batas maksimal '.config('perpustakaan.maks_pinjam').' buku pinjaman aktif sudah tercapai.']);
            }
            if ($anggota->peminjamans()->aktif()->where('buku_id', $buku->id)->exists()) {
                throw ValidationException::withMessages(['buku_id' => 'Anggota sedang meminjam buku yang sama.']);
            }

            $tglPinjam = Carbon::parse($data['tgl_pinjam']);

            Peminjaman::create([
                'anggota_id' => $anggota->id,
                'buku_id' => $buku->id,
                'petugas_id' => $request->user()->id,
                'tgl_pinjam' => $tglPinjam,
                'tgl_jatuh_tempo' => $tglPinjam->copy()->addDays((int) $data['lama']),
                'status' => 'dipinjam',
                'catatan' => $data['catatan'] ?? null,
            ]);

            $buku->decrement('stok');
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    /** Proses pengembalian + hitung denda otomatis. */
    public function kembali(Peminjaman $peminjaman): RedirectResponse
    {
        $denda = 0;

        DB::transaction(function () use ($peminjaman, &$denda) {
            $p = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($p->status === 'dikembalikan') {
                throw ValidationException::withMessages(['status' => 'Buku ini sudah dikembalikan sebelumnya.']);
            }

            $tgl = today();
            $denda = Peminjaman::hitungDenda($p->tgl_jatuh_tempo, $tgl);

            $p->update([
                'tgl_kembali' => $tgl,
                'denda' => $denda,
                'status' => 'dikembalikan',
            ]);

            $p->buku()->increment('stok');
        });

        $pesan = 'Buku berhasil dikembalikan.';
        if ($denda > 0) {
            $pesan .= ' Denda keterlambatan: Rp '.number_format($denda, 0, ',', '.').'.';
        }

        return redirect()->route('peminjaman.index')->with('success', $pesan);
    }

    /** Riwayat pinjaman milik anggota yang sedang login. */
    public function saya(Request $request)
    {
        $anggota = $request->user()->anggota;
        abort_unless($anggota, 403, 'Akun Anda belum terhubung dengan data anggota.');

        $peminjaman = $anggota->peminjamans()->with('buku')->latest('id')->paginate(10);

        return view('peminjaman.saya', compact('peminjaman', 'anggota'));
    }
}
