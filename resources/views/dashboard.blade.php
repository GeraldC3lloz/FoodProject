@extends('main')

@section('title', 'Dashboard — Warung Makan Puede')

@section('content')

<h2 class="h4 mb-3">Dashboard</h2>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <h3 class="h6 text-muted">Total Menu</h3>
            <p class="h3 mb-0">{{ $totalMenu }}</p>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <h3 class="h6 text-muted">Menu Habis</h3>
            <p class="h3 mb-0 text-danger">{{ $menuHabis }}</p>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <h3 class="h6 text-muted">Nilai Stok</h3>
            <p class="h3 mb-0">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</p>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm"><div class="card-body">
            <h3 class="h6 text-muted">Di Tempat Sampah</h3>
            <p class="h3 mb-0">{{ $menuTerhapus }}</p>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="h6">Menu per Kategori</h3>
                <table class="table table-sm mb-0">
                    <tbody>
                    @foreach ($perKategori as $kat)
                        <tr>
                            <td>{{ $kat->category }}</td>
                            <td class="text-end"><span class="badge bg-secondary">{{ $kat->total }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="h6">Perlu Tambah Stok</h3>
                <ul class="mb-0">
                    @forelse ($stokRendah as $f)
                        <li>{{ $f->name }} — sisa {{ $f->stock }}</li>
                    @empty
                        <li class="text-muted">Semua stok aman.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection