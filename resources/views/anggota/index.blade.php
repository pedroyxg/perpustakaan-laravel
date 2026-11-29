@extends('layouts.app')
@section('title', 'Data Anggota')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Anggota</h4>
    <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
</div>
<form class="mb-3" method="GET"><div class="input-group">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, nomor anggota, telepon...">
    <button class="btn btn-outline-secondary">Cari</button>
</div></form>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>No. Anggota</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($anggota as $a)
        <tr>
            <td>{{ $a->nomor_anggota }}</td><td>{{ $a->nama }}</td><td>{{ $a->user?->email ?? '-' }}</td><td>{{ $a->telepon ?? '-' }}</td>
            <td><span class="badge {{ $a->isAktif() ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($a->status) }}</span></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('anggota.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('anggota.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Data anggota tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $anggota->links() }}</div>
@endsection
