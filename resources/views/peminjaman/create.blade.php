@extends('layouts.app')
@section('title', 'Peminjaman Baru')
@section('content')
<h4 class="mb-3">Peminjaman Baru</h4>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('peminjaman.store') }}">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Anggota</label>
            <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                <option value="">-- Pilih anggota --</option>
                @foreach($anggota as $a)
                    <option value="{{ $a->id }}" @selected(old('anggota_id') == $a->id)>{{ $a->nomor_anggota }} - {{ $a->nama }}</option>
                @endforeach
            </select>
            @error('anggota_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Buku (hanya yang stoknya tersedia)</label>
            <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
                <option value="">-- Pilih buku --</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}" @selected(old('buku_id') == $b->id)>{{ $b->kode }} - {{ $b->judul }} (stok {{ $b->stok }})</option>
                @endforeach
            </select>
            @error('buku_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam', today()->toDateString()) }}" max="{{ today()->toDateString() }}" class="form-control @error('tgl_pinjam') is-invalid @enderror" required>
            @error('tgl_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Lama Pinjam (hari)</label>
            <input type="number" name="lama" value="{{ old('lama', $lamaDefault) }}" min="1" max="30" class="form-control @error('lama') is-invalid @enderror" required>
            @error('lama')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Catatan (opsional)</label>
            <input type="text" name="catatan" value="{{ old('catatan') }}" class="form-control @error('catatan') is-invalid @enderror">
            @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
