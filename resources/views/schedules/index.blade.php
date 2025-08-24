@extends('layouts.app')

@section('content')
<div class="container mt-4">
    {{-- alert message --}}
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <h2 class="mb-3">Daftar Jadwal Email</h2>

    {{-- form search --}}
    <form method="GET" action="{{ route('schedules.index') }}" class="mb-3 d-flex gap-2">
        <input type="text" name="search" class="form-control" 
               placeholder="Cari nama/email/judul (harus persis)" 
               value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Cari</button>
        <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Refresh</a>
    </form>

    <div class="mb-3">
        <a href="{{ route('schedules.create') }}" class="btn btn-success">+ Buat Jadwal</a>
    </div>

    {{-- pending --}}
    <h4 class="mb-2">Menunggu Terkirim</h4>
    <table class="table table-bordered table-striped mb-4 text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Email Tujuan</th>
                <th>Judul</th>
                <th>Tanggal Kirim</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pending as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->email_tujuan }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->tanggal_dikirim }}</td>
                    <td>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('schedules.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('schedules.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus jadwal ini?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada jadwal</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- sent --}}
    <h4 class="mb-2">Sudah Terkirim</h4>
    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>Email Tujuan</th>
                <th>Judul</th>
                <th>Tanggal Kirim</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sent as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->email_tujuan }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->tanggal_dikirim }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada email terkirim</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
