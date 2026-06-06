{{-- @extends menunjukkan layout mana yang digunakan --}}
@extends('layouts.app')

{{-- @section mengisi slot @yield('title') di layout --}}
@section('title', 'Beranda')

{{-- @section('content') mengisi slot @yield('content') di layout --}}
@section('content')

    <x-alert type="success" message="Selamat datang di Laravel 13!" />
    <x-alert type="warning" message="Ini adalah latihan Blade Component." />
    <x-alert type="danger" message="Contoh alert error Bootstrap." />

    {{-- Jumbotron / Hero Section --}}
    <div class="bg-dark mb-4 p-5 rounded-3 text-white">
        <div class="py-3 container-fluid">
            <h1 class="text-danger display-5 fw-bold">🎓 Belajar Laravel 13</h1>
            <p class="col-md-8 fs-4">
                Selamat datang di modul praktikum Laravel. Mari belajar
                membangun aplikasi web modern bersama!
            </p>
            <a class="btn btn-danger btn-lg" href="/mulai" role="button">
                Mulai Belajar →
            </a>
        </div>
    </div>

    {{-- Fitur Cards --}}
    <div class="row g-4">
        <div class="col-md-4">
            <div class="shadow-sm h-100 card">
                <div class="card-body">
                    <h5 class="card-title">🚀 MVC Architecture</h5>
                    <p class="card-text">
                        Pelajari konsep Model-View-Controller yang terstruktur
                        dan modular untuk pengembangan aplikasi yang scalable.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="shadow-sm h-100 card">
                <div class="card-body">
                    <h5 class="card-title">🗄️ Eloquent ORM</h5>
                    <p class="card-text">
                        Berinteraksi dengan database menggunakan Eloquent ORM
                        yang intuitif dan powerful tanpa menulis SQL manual.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="shadow-sm h-100 card">
                <div class="card-body">
                    <h5 class="card-title">🎨 Blade Template</h5>
                    <p class="card-text">
                        Gunakan Blade Template Engine untuk membuat tampilan
                        web yang dinamis dan reusable dengan sintaks yang bersih.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- Menambahkan CSS tambahan khusus untuk halaman ini --}}
@push('styles')
    <style>
        .card:hover { transform: translateY(-5px); transition: transform 0.3s ease; }
    </style>
@endpush
