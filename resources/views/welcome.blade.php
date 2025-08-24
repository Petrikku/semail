@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Selamat Datang di Sistem Email Scheduler</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Upload File</h5>
                                    <p>Upload file Checksheet, Master Schedule</p>
                                    <a href="{{ route('files.create') }}" class="btn btn-primary">Upload File</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Lihat File</h5>
                                    <p>Lihat file Checksheet, Master Schedule</p>
                                    <a href="{{ route('files.index') }}" class="btn btn-info">Lihat File</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @auth
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Schedule Email</h5>
                                    <p>Buat jadwal pengiriman email</p>
                                    <a href="{{ route('schedules.create') }}" class="btn btn-success">Buat Schedule</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Lihat Schedule</h5>
                                    <p>Lihat semua jadwal email</p>
                                    <a href="{{ route('schedules.index') }}" class="btn btn-warning">Lihat Schedule</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endauth
                </div>
                </div>
        </div>
    </div>
</div>
@endsection