@extends('layouts.app')
@section('title', 'Sesi Berakhir')
@section('content')
<div class="text-center mt-5">
    <h1 class="display-3 fw-bold text-primary">419</h1>
    <h4>Sesi Berakhir</h4>
    <p class="text-muted">Sesi Anda telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection
