@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card-body">
        <div class="d-flex flex-column justify-content-center align-items-center">
            <h1>Selamat Datang di Sistem Informasi Pembayaran SPP</h1>
            <h2>SMA NEGERI 1 LUMBAN JULU</h2>
            <img src="{{ asset('assets/static/images/logo-sumut.png') }}" alt="logo-sumut" class="img-fluid w-25" />
        </div>

        <div class="row mt-5">
            <div class="col-6 d-flex justify-content-center align-items-center">
                <div class="card text-white bg-primary mb-3" style="max-width: 25rem;">
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col float-end">
                                <img src="{{ asset('assets/static/images/icon/school.png') }}" alt="icon" class="img-fluid w-75" />
                            </div>
                            <div class="col d-flex flex-column justify-content-center align-items-center">
                                <h5 class="card-title">Nama Sekolah</h5>
                                <p class="card-text">
                                    SMAN 1 LUMBANJULU
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 d-flex justify-content-center align-items-center">
                <div class="card text-white bg-primary mb-3" style="max-width: 25rem;">
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col float-end">
                                <img src="{{ asset('assets/static/images/icon/head.png') }}" alt="icon" class="img-fluid w-75" />
                            </div>
                            <div class="col d-flex flex-column justify-content-center align-items-center">
                                <h5 class="card-title">Nama Kepala Sekolah</h5>
                                <p class="card-text">
                                    {{ $kepalaSekolah->first_name.' '.$kepalaSekolah->last_name }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-6 d-flex justify-content-center align-items-center">
                <div class="card text-white bg-primary mb-3" style="max-width: 25rem;">
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col float-end">
                                <img src="{{ asset('assets/static/images/icon/student.png') }}" alt="icon" class="img-fluid w-75" />
                            </div>
                            <div class="col d-flex flex-column justify-content-center align-items-center">
                                <h5 class="card-title">Siswa aktif</h5>
                                <p class="card-text">
                                    {{ $siswa }} Orang
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 d-flex justify-content-center align-items-center">
                <div class="card text-white bg-primary mb-3" style="max-width: 25rem;">
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col float-end">
                                <img src="{{ asset('assets/static/images/icon/teacher.png') }}" alt="icon" class="img-fluid w-75" />
                            </div>
                            <div class="col d-flex flex-column justify-content-center align-items-center">
                                <h5 class="card-title">Pengguna Aktif</h5>
                                <p class="card-text">
                                    {{ $pengguna }} Orang
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
