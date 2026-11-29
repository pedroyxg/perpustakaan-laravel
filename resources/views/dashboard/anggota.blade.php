@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-3">Halo, {{ auth()->user()->name }}</h4>
@if($anggota)
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Nomor Anggota</div><div class="fs-5 fw-bold">{{ $anggota->nomor_anggota }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Pinjaman Aktif</div><div class="fs-5 fw-bold">{{ $aktif->count() }} / {{ config('perpustakaan.maks_pinjam') }}</div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">Denda Berjalan</div><div class="fs-5 fw-bold text-danger">Rp {{ number_format($dendaBerjalan, 0, ',', '.') }}</div></div></div></div>
</div>
<div class="card"><div class="card-header bg-white fw-semibold">Buku yang Sedang Dipinjam</div>
    <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Judul</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($aktif as $p)
            <tr><td>{{ $p->buku->judul }}</td><td>{{ $p->tgl_pinjam->translatedFormat('d M Y') }}</td>
                <td>{{ $p->tgl_jatuh_tempo->translatedFormat('d M Y') }}</td><td>@include('peminjaman._status', ['p' => $p])</td></tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Anda tidak sedang meminjam buku. <a href="{{ route('katalog') }}">Lihat katalog</a>.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@else
<div class="alert alert-warning">Akun Anda belum terhubung dengan data anggota. Hubungi petugas perpustakaan.</div>
@endif
@endsection
