@extends('layouts.app')
@section('title', 'Daftar Anggota')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        <div class="text-center mb-4"><h3>Pendaftaran Anggota</h3></div>
        <div class="card"><div class="card-body p-4">
            <form method="POST" action="{{ url('/register') }}">
                @csrf
                @foreach ([['name','Nama Lengkap','text'],['email','Email','email'],['telepon','No. Telepon','text']] as [$f,$l,$t])
                    <div class="mb-3">
                        <label class="form-label">{{ $l }}</label>
                        <input type="{{ $t }}" name="{{ $f }}" value="{{ old($f) }}" class="form-control @error($f) is-invalid @enderror" {{ $f !== 'telepon' ? 'required' : '' }}>
                        @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password (min. 8 karakter)</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ulangi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-primary w-100">Daftar</button>
            </form>
        </div></div>
        <p class="text-center mt-3">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
