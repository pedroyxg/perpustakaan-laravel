@extends('layouts.app')
@section('title', 'Pinjaman Saya')
@section('content')
<h4 class="mb-3">Riwayat Pinjaman Saya</h4>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead class="table-light"><tr><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th><th class="text-end">Denda</th></tr></thead>
    <tbody>
    @forelse($peminjaman as $p)
        <tr>
            <td>{{ $p->buku->judul }}</td>
            <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
            <td>{{ $p->tgl_jatuh_tempo->format('d/m/Y') }}</td>
            <td>{{ $p->tgl_kembali?->format('d/m/Y') ?? '-' }}</td>
            <td>@include('peminjaman._status', ['p' => $p])</td>
            <td class="text-end">Rp {{ number_format($p->status === 'dikembalikan' ? $p->denda : $p->dendaSaatIni(), 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat peminjaman.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $peminjaman->links() }}</div>
@endsection
