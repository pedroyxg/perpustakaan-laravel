@extends('layouts.app')
@section('title', 'Laporan Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h4 class="mb-0">Laporan Peminjaman</h4>
    <div>
        <a href="{{ route('laporan.export', request()->query()) }}" class="btn btn-success">Ekspor CSV/Excel</a>
        <button onclick="window.print()" class="btn btn-outline-primary">Cetak / Simpan PDF</button>
    </div>
</div>

<form class="row g-2 mb-3 no-print" method="GET">
    <div class="col-md-3"><label class="form-label small mb-0">Dari tanggal</label>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control @error('dari') is-invalid @enderror"></div>
    <div class="col-md-3"><label class="form-label small mb-0">Sampai tanggal</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control @error('sampai') is-invalid @enderror">
        @error('sampai')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="col-md-3"><label class="form-label small mb-0">Status</label>
        <select name="status" class="form-select">
            <option value="">Semua</option>
            @foreach (['dipinjam' => 'Sedang dipinjam', 'terlambat' => 'Terlambat', 'dikembalikan' => 'Dikembalikan'] as $v => $l)
                <option value="{{ $v }}" @selected(request('status') === $v)>{{ $l }}</option>
            @endforeach
        </select></div>
    <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">Tampilkan</button></div>
</form>

<div class="card"><div class="card-body">
    <div class="text-center mb-3">
        <h5 class="mb-0">LAPORAN PEMINJAMAN BUKU</h5>
        <div class="text-muted">{{ config('app.name') }}</div>
        <div class="small">Periode: {{ request('dari') ? \Carbon\Carbon::parse(request('dari'))->translatedFormat('d F Y') : 'Awal' }}
            s/d {{ request('sampai') ? \Carbon\Carbon::parse(request('sampai'))->translatedFormat('d F Y') : 'Sekarang' }}</div>
    </div>
    <div class="row text-center mb-3">
        <div class="col"><div class="small text-muted">Total Transaksi</div><div class="fw-bold">{{ $ringkasan['total'] }}</div></div>
        <div class="col"><div class="small text-muted">Belum Kembali</div><div class="fw-bold">{{ $ringkasan['dipinjam'] }}</div></div>
        <div class="col"><div class="small text-muted">Dikembalikan</div><div class="fw-bold">{{ $ringkasan['dikembalikan'] }}</div></div>
        <div class="col"><div class="small text-muted">Total Denda</div><div class="fw-bold">Rp {{ number_format($ringkasan['denda'], 0, ',', '.') }}</div></div>
    </div>
    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light"><tr><th>No</th><th>Anggota</th><th>Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th><th class="text-end">Denda</th></tr></thead>
        <tbody>
        @forelse($data as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td><td>{{ $p->anggota->nama }}</td><td>{{ $p->buku->judul }}</td>
                <td>{{ $p->tgl_pinjam->format('d/m/Y') }}</td><td>{{ $p->tgl_jatuh_tempo->format('d/m/Y') }}</td>
                <td>{{ $p->tgl_kembali?->format('d/m/Y') ?? '-' }}</td>
                <td>{{ $p->status === 'dikembalikan' ? 'Dikembalikan' : ($p->isTerlambat() ? 'Terlambat' : 'Dipinjam') }}</td>
                <td class="text-end">Rp {{ number_format($p->status === 'dikembalikan' ? $p->denda : $p->dendaSaatIni(), 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">Tidak ada data pada filter ini.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="small text-muted text-end">Dicetak: {{ now()->translatedFormat('d F Y H:i') }} oleh {{ auth()->user()->name }}</div>
</div></div>
@endsection
