@extends('main')

@section('title', 'Beranda — Warung Makan Puede')

@section('content')

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4">Menu rumahan, harga pelajar</h2>
                <p>Semua masakan dibuat saat dipesan. Silakan lihat daftar menu kami.</p>
                <a href="/foods" class="btn btn-primary">Lihat Daftar Menu</a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="h6 text-muted">Jam Buka</h3>
                <p class="mb-1">Senin – Sabtu: 09.00 – 21.00</p>
                <p class="mb-0">Minggu: 10.00 – 18.00</p>
            </div>
        </div>
    </div>
</div>

@endsection