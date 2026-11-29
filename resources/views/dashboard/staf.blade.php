@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3 mb-4">
    @foreach ([
        ['Judul Buku', $stat['buku'], 'primary'],
        ['Total Eksemplar Tersedia', $stat['eksemplar'], 'success'],
        ['Anggota Aktif', $stat['anggota'], 'info'],
        ['Sedang Dipinjam', $stat['dipinjam'], 'warning'],
        ['Terlambat', $stat['terlambat'], 'danger'],
        ['Total Denda Terkumpul', 'Rp '.number_format($stat['denda'], 0, ',', '.'), 'secondary'],
    ] as [$label, $nilai, $warna])
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card h-100 border-start border-4 border-{{ $warna }}"><div class="card-body">
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-4 fw-bold">{{ $nilai }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card"><div class="card-header bg-white fw-semibold">Peminjaman Terbaru</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Anggota</th><th>Buku</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($terbaru as $p)
                    <tr><td>{{ $p->anggota->nama }}</td><td>{{ $p->buku->judul }}</td>
                        <td>@include('peminjaman._status', ['p' => $p])</td></tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header bg-white fw-semibold text-danger">Pinjaman Terlambat</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh Tempo</th><th class="text-end">Denda</th></tr></thead>
                <tbody>
                @forelse($terlambat as $p)
                    <tr><td>{{ $p->anggota->nama }}</td><td>{{ $p->buku->judul }}</td>
                        <td>{{ $p->tgl_jatuh_tempo->translatedFormat('d M Y') }}</td>
                        <td class="text-end">Rp {{ number_format($p->dendaSaatIni(), 0, ',', '.') }}</td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Tidak ada pinjaman terlambat.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
