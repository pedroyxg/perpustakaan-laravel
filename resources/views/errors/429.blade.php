@extends('layouts.app')
@section('title', 'Terlalu Banyak Percobaan')
@section('content')
<div class="text-center mt-5">
    <h1 class="display-3 fw-bold text-primary">429</h1>
    <h4>Terlalu Banyak Percobaan</h4>
    <p class="text-muted">Mohon tunggu sebentar sebelum mencoba lagi.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
</div>
@endsection
