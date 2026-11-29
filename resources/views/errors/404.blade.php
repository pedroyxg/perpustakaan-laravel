@extends('layouts.app')
@section('title', 'Halaman Tidak Ditemukan')
@section('content')
<div class="text-center mt-5">
    <h1 class="display-3 fw-bold text-primary">404</h1>
    <h4>Halaman Tidak Ditemukan</h4>
    <p class="text-muted">Halaman yang Anda cari tidak ada.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection
