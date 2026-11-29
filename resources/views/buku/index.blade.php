@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Buku</h4>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>
<form class="mb-3" method="GET"><div class="input-group">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul, pengarang, kode, kategori...">
    <button class="btn btn-outline-secondary">Cari</button>
</div></form>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Kode</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Rak</th><th class="text-center">Stok</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($buku as $b)
        <tr>
            <td>{{ $b->kode }}</td><td>{{ $b->judul }}<div class="small text-muted">{{ $b->penerbit }} {{ $b->tahun_terbit }}</div></td>
            <td>{{ $b->pengarang }}</td><td>{{ $b->kategori }}</td><td>{{ $b->rak ?? '-' }}</td>
            <td class="text-center"><span class="badge {{ $b->stok > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $b->stok }}</span></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('buku.edit', $b) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('buku.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Data buku tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $buku->links() }}</div>
@endsection
