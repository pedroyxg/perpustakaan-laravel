@extends('layouts.app')
@section('title', $anggota->exists ? 'Edit Anggota' : 'Tambah Anggota')
@section('content')
<h4 class="mb-3">{{ $anggota->exists ? 'Edit Anggota' : 'Tambah Anggota' }}</h4>
<div class="card"><div class="card-body">
<form method="POST" action="{{ $anggota->exists ? route('anggota.update', $anggota) : route('anggota.store') }}">
    @csrf
    @if($anggota->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $anggota->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Email (untuk login)</label>
            <input type="email" name="email" value="{{ old('email', $anggota->user?->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Password {{ $anggota->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $anggota->exists ? '' : 'required' }}>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon', $anggota->telepon) }}" class="form-control @error('telepon') is-invalid @enderror">
            @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                @foreach (['aktif','nonaktif'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $anggota->status) === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>
            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
