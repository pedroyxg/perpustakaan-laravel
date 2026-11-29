@extends('layouts.app')
@section('title', $petugas->exists ? 'Edit Petugas' : 'Tambah Petugas')
@section('content')
<h4 class="mb-3">{{ $petugas->exists ? 'Edit Petugas' : 'Tambah Petugas' }}</h4>
<div class="card"><div class="card-body">
<form method="POST" action="{{ $petugas->exists ? route('petugas.update', $petugas) : route('petugas.store') }}">
    @csrf
    @if($petugas->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name', $petugas->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $petugas->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Password {{ $petugas->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $petugas->exists ? '' : 'required' }}>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('petugas.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
