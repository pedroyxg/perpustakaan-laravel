@extends('layouts.app')
@section('title', 'Katalog Buku')
@section('content')
<h4 class="mb-3">Katalog Buku</h4>
<form class="mb-3" method="GET"><div class="input-group">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, pengarang, kategori...">
    <button class="btn btn-outline-secondary">Cari</button>
</div></form>
<div class="row g-3">
@forelse($buku as $b)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100"><div class="card-body">
            <span class="badge bg-light text-dark mb-2">{{ $b->kategori }}</span>
            <h6 class="card-title">{{ $b->judul }}</h6>
            <div class="small text-muted">{{ $b->pengarang }}<br>{{ $b->penerbit }} {{ $b->tahun_terbit }}</div>
        </div>
        <div class="card-footer bg-white small d-flex justify-content-between">
            <span>Rak: {{ $b->rak ?? '-' }}</span>
            <span class="{{ $b->stok > 0 ? 'text-success' : 'text-danger' }}">{{ $b->stok > 0 ? 'Tersedia ('.$b->stok.')' : 'Dipinjam semua' }}</span>
        </div></div>
    </div>
@empty
    <div class="col-12"><div class="alert alert-light text-center">Buku tidak ditemukan.</div></div>
@endforelse
</div>
<div class="mt-3">{{ $buku->links() }}</div>
@endsection
