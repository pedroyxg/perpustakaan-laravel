@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Peminjaman & Pengembalian</h4>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Peminjaman Baru</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-7"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama anggota / judul buku..."></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (['dipinjam' => 'Sedang dipinjam', 'terlambat' => 'Terlambat', 'dikembalikan' => 'Dikembalikan'] as $v => $l)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th><th class="text-end">Denda</th><th></th></tr></thead>
    <tbody>
    @forelse($peminjaman as $p)
        <tr>
            <td>{{ $p->anggota->nama }}<div class="small text-muted">{{ $p->anggota->nomor_anggota }}</div></td>
            <td>{{ $p->buku->judul }}</td>
            <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td>
            <td>{{ $p->tgl_jatuh_tempo->format('d/m/Y') }}</td>
            <td>{{ $p->tgl_kembali?->format('d/m/Y') ?? '-' }}</td>
            <td>@include('peminjaman._status', ['p' => $p])</td>
            <td class="text-end">Rp {{ number_format($p->status === 'dikembalikan' ? $p->denda : $p->dendaSaatIni(), 0, ',', '.') }}</td>
            <td class="text-end">
                @if($p->status === 'dipinjam')
                    <form action="{{ route('peminjaman.kembali', $p) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm btn-success">Kembalikan</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data peminjaman.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $peminjaman->links() }}</div>
<p class="small text-muted mt-2">Denda: Rp {{ number_format(config('perpustakaan.denda_per_hari'), 0, ',', '.') }} per hari keterlambatan.</p>
@endsection
