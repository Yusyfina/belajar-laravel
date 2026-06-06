@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
    <div class="row">
        <div class="mb-4 col-12">
            <h1 class="display-6 fw-bold">Tentang Modul Ini</h1>
            <hr>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <h3>Apa Itu Modul Ini?</h3>
            <p class="lead">
                Modul Praktikum Laravel adalah panduan lengkap untuk mempelajari
                pengembangan web menggunakan framework Laravel 13.
            </p>
            <p>
                Modul ini dirancang untuk mahasiswa semester awal yang baru mulai
                belajar pemrograman web. Setiap bab disusun secara sistematis
                dengan penjelasan yang mudah dipahami dan contoh kode yang dapat
                langsung dipraktikkan.
            </p>

            <h4 class="mt-4">Tim Pengajar</h4>
            <div class="row g-3">
                @foreach ($tim as $anggota)
                    <div class="col-md-4">
                        <div class="text-center card">
                            <div class="card-body">
                                <div class="d-inline-flex align-items-center justify-content-center bg-secondary mb-3 rounded-circle"
                                     style="width: 80px; height: 80px; font-size: 2rem;">
                                    👤
                                </div>
                                <h6 class="card-title fw-bold">{{ $anggota['nama'] }}</h6>
                                <p class="text-muted card-text small">{{ $anggota['peran'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-4">
            <div class="bg-dark text-white card">
                <div class="card-header fw-bold">📊 Info Modul</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between bg-dark text-white">
                        <span>Versi Laravel</span> <strong>13.x</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-dark text-white">
                        <span>Total Bab</span> <strong>9 Bab</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-dark text-white">
                        <span>Bahasa</span> <strong>Indonesia</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-dark text-white">
                        <span>Level</span> <strong>Pemula</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
