@extends('layouts.app')
@section('title', 'Terjadi Kesalahan')
@section('content')
<div class="text-center mt-5">
    <h1 class="display-3 fw-bold text-primary">500</h1>
    <h4>Terjadi Kesalahan</h4>
    <p class="text-muted">Maaf, terjadi kesalahan pada server.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection
