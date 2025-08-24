@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Buat Jadwal Email</h2>

    {{-- tampilkan error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('schedules.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>

        <div class="mb-3">
            <label for="email_tujuan" class="form-label">Email Tujuan</label>
            <input type="email" name="email_tujuan" class="form-control" value="{{ old('email_tujuan') }}" required>
        </div>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Email</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi Email</label>
            <textarea name="isi" rows="4" class="form-control" required>{{ old('isi') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="tanggal_dikirim" class="form-label">Tanggal Kirim</label>
            <input type="datetime-local" name="tanggal_dikirim" class="form-control" value="{{ old('tanggal_dikirim') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
        <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
