@extends('layouts.app')
@section('title', 'Data Petugas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Petugas</h4>
    <a href="{{ route('petugas.create') }}" class="btn btn-primary">+ Tambah Petugas</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Nama</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($petugas as $p)
        <tr><td>{{ $p->name }}</td><td>{{ $p->email }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('petugas.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('petugas.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus petugas ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td></tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada petugas.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $petugas->links() }}</div>
@endsection
