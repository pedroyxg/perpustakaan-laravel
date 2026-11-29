@extends('layouts.app')
@section('title', $buku->exists ? 'Edit Buku' : 'Tambah Buku')
@section('content')
<h4 class="mb-3">{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h4>
<div class="card"><div class="card-body">
<form method="POST" action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}">
    @csrf
    @if($buku->exists) @method('PUT') @endif
    <div class="row">
    @foreach ([
        ['kode','Kode Buku','text','col-md-3'],['judul','Judul','text','col-md-9'],
        ['pengarang','Pengarang','text','col-md-6'],['penerbit','Penerbit','text','col-md-6'],
        ['tahun_terbit','Tahun Terbit','number','col-md-3'],['kategori','Kategori','text','col-md-3'],
        ['rak','Rak','text','col-md-3'],['stok','Stok','number','col-md-3'],
    ] as [$f,$l,$t,$c])
        <div class="{{ $c }} mb-3">
            <label class="form-label">{{ $l }}</label>
            <input type="{{ $t }}" name="{{ $f }}" value="{{ old($f, $buku->$f) }}" class="form-control @error($f) is-invalid @enderror" {{ in_array($f, ['kode','judul','pengarang','kategori','stok']) ? 'required' : '' }}>
            @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endforeach
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
