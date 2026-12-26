@extends('main')

@section('title', $food->name)

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Detail Menu</h2>
            <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="h4">{{ $food->name }}</h3>
                <p class="text-muted">{{ $food->description ?: 'Tidak ada deskripsi untuk menu ini.' }}</p>

                <table class="table table-bordered mb-0">
                    <tr><th style="width:180px">Kategori</th><td>{{ $food->category }}</td></tr>
                    <tr><th>Harga</th><td>Rp {{ number_format($food->price, 0, ',', '.') }}</td></tr>
                    <tr><th>Stok</th><td>{{ $food->stock }} porsi</td></tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($food->stock > 0)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                    <tr><th>Ditambahkan</th><td>{{ $food->created_at->format('d M Y, H:i') }}</td></tr>
                </table>

                <h3 class="h6 mt-4">Bahan yang dipakai</h3>
                <ul class="mb-0">
                    @forelse ($food->ingredients as $bahan)
                        <li>{{ $bahan->name }} — {{ $bahan->pivot->quantity }} {{ $bahan->unit }}</li>
                    @empty
                        <li class="text-muted">Belum ada data bahan.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection