<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', 'in:dipinjam,terlambat,dikembalikan'],
        ]);

        $data = $this->query($request)->get();

        $ringkasan = [
            'total' => $data->count(),
            'dipinjam' => $data->where('status', 'dipinjam')->count(),
            'dikembalikan' => $data->where('status', 'dikembalikan')->count(),
            'denda' => (int) $data->sum('denda'),
        ];

        return view('laporan.index', compact('data', 'ringkasan'));
    }

    /** Ekspor CSV (dapat dibuka di Excel). */
    public function export(Request $request): StreamedResponse
    {
        $data = $this->query($request)->get();
        $nama = 'laporan-peminjaman-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['No', 'No. Anggota', 'Nama Anggota', 'Kode Buku', 'Judul Buku',
                'Tgl Pinjam', 'Jatuh Tempo', 'Tgl Kembali', 'Status', 'Denda (Rp)'], ';');

            foreach ($data as $i => $p) {
                fputcsv($out, [
                    $i + 1,
                    $p->anggota->nomor_anggota,
                    $p->anggota->nama,
                    $p->buku->kode,
                    $p->buku->judul,
                    $p->tgl_pinjam->format('d-m-Y'),
                    $p->tgl_jatuh_tempo->format('d-m-Y'),
                    $p->tgl_kembali?->format('d-m-Y') ?? '-',
                    $p->status === 'dipinjam' && $p->isTerlambat() ? 'terlambat' : $p->status,
                    $p->status === 'dikembalikan' ? $p->denda : $p->dendaSaatIni(),
                ], ';');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(Request $request): Builder
    {
        return Peminjaman::with(['anggota', 'buku'])
            ->when($request->dari, fn ($q, $v) => $q->whereDate('tgl_pinjam', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tgl_pinjam', '<=', $v))
            ->when($request->status === 'dipinjam', fn ($q) => $q->aktif())
            ->when($request->status === 'terlambat', fn ($q) => $q->terlambat())
            ->when($request->status === 'dikembalikan', fn ($q) => $q->where('status', 'dikembalikan'))
            ->orderBy('tgl_pinjam')->orderBy('id');
    }
}
