@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')
<div class="text-center mt-5">
    <h1 class="display-3 fw-bold text-primary">403</h1>
    <h4>Akses Ditolak</h4>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection
