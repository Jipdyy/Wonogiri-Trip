@extends('layout.app')

@section('title', 'Dashboard - Wonogiri Trip')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Wonogiri Trip</h4>
        <p class="text-muted small mb-0">Dashboard pengelolaan data & layanan</p>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="mb-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">
            Logout
        </button>
    </form>
</div>

<div>
    <h4 class="fw-semibold mb-4">Selamat datang, {{ auth()->user()->full_name }}</h4>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Data Master</h6>
                <h5 class="card-title fw-bold mb-3">Kategori</h5>
                <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">
                    Kelola Kategori
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Data Master</h6>
                <h5 class="card-title fw-bold mb-3">Paket Wisata</h5>
                <a href="{{ route('vacations.index') }}" class="btn btn-primary btn-sm">
                    Kelola Paket Wisata
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2">Transaksi</h6>
                <h5 class="card-title fw-bold mb-3">Reservasi</h5>
                <a href="" class="btn btn-primary btn-sm">
                    Lihat Reservasi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection