@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4><i class="fas fa-folder-open me-2"></i>Daftar File Upload</h4>
                    <a href="{{ route('files.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Upload File Baru
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Search Bar -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form action="{{ route('files.index') }}" method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control me-2" 
                                       placeholder="Cari file..." value="{{ $search ?? '' }}">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if($search ?? false)
                                    <a href="{{ route('files.index') }}" class="btn btn-outline-secondary ms-2">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tipe File</th>
                                    <th>Nama File</th>
                                    <th>Ukuran</th>
                                    <th>Tanggal Upload</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($files->count() > 0)
                                    @foreach($files as $file)
                                    <tr>
                                        <td><strong>{{ $file->nama }}</strong></td>
                                        <td>
                                            @if($file->tipe_file == 'checksheet')
                                                <span class="badge bg-info">Checksheet</span>
                                            @elseif($file->tipe_file == 'master_schedule')
                                                <span class="badge bg-warning">Master Schedule</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $file->tipe_file }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $file->nama_asli }}</td>
                                        <td>{{ $file->ukuran_file_formatted }}</td>
                                        <td>{{ $file->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('files.download', $file->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-download me-1"></i>Download
                                            </a>
                                            @auth
                                                <form action="{{ route('files.destroy', $file->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            onclick="return confirm('Yakin mau hapus file ini?')">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            @endauth
                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            @if($search ?? false)
                                                <p class="text-muted">Tidak ada file yang ditemukan untuk pencarian "{{ $search }}"</p>
                                            @else
                                                <p class="text-muted">Belum ada file yang diupload</p>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection