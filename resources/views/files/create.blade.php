@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4><i class="fas fa-upload me-2"></i>Upload File</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama') }}" 
                                   placeholder="Masukkan nama file" required>
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tipe_file" class="form-label">Tipe File <span class="text-danger">*</span></label>
                            <select class="form-select @error('tipe_file') is-invalid @enderror" 
                                    id="tipe_file" name="tipe_file" required>
                                <option value="">--Pilih Tipe File--</option>
                                <option value="checksheet" {{ old('tipe_file') == 'checksheet' ? 'selected' : '' }}>Checksheet</option>
                                <option value="master_schedule" {{ old('tipe_file') == 'master_schedule' ? 'selected' : '' }}>Master Schedule</option>
                            </select>
                            @error('tipe_file')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Pilih File <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                   id="file" name="file" required>
                            @error('file')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Maksimal ukuran file: 10MB</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-1"></i>Upload File
                            </button>
                            <a href="{{ route('files.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
