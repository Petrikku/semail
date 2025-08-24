@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Edit Jadwal Email</h2>

    <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $schedule->nama) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email Tujuan</label>
            <input type="email" name="email_tujuan" class="form-control" value="{{ old('email_tujuan', $schedule->email_tujuan) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $schedule->judul) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" class="form-control" rows="4" required>{{ old('isi', $schedule->isi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Kirim</label>
            <input type="datetime-local" name="tanggal_dikirim" class="form-control" value="{{ old('tanggal_dikirim', \Carbon\Carbon::parse($schedule->tanggal_dikirim)->format('Y-m-d\TH:i')) }}" required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
