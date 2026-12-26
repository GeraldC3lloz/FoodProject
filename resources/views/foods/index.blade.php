@extends('main')

@section('title', 'Daftar Menu — Warung Makan Puede')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="h4 mb-0">Daftar Menu</h2>
        <p class="text-muted small mb-0">Total {{ $foods->total() }} menu terdaftar.</p>
    </div>

    @auth
        <div class="d-flex gap-2">
            <a href="{{ route('foods.export') }}" class="btn btn-outline-success text-nowrap">Ekspor CSV</a>
            <a href="{{ route('foods.create') }}" class="btn btn-primary text-nowrap">+ Tambah Menu</a>
        </div>
    @endauth
</div>

<form action="/foods" method="GET" class="row g-2 mb-3 align-items-center">
    <div class="col-md-6">
        <input type="text" name="cari" class="form-control"
               placeholder="Cari nama menu..." value="{{ request('cari') }}">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach (['Makanan', 'Minuman', 'Snack', 'Dessert'] as $kat)
                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-secondary">Filter</button>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">#</th>
                    <th>Nama Menu</th>
                    <th style="width:130px">Kategori</th>
                    <th style="width:140px" class="text-end">Harga</th>
                    <th style="width:110px" class="text-center">Status</th>
                    <th style="width:180px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($foods as $food)
                <tr>
                    <td>{{ $loop->iteration + ($foods->currentPage() - 1) * $foods->perPage() }}</td>
                    <td>
                        <strong>{{ $food->name }}</strong>
                        @if ($food->description)
                            <div class="text-muted small">{{ Str::limit($food->description, 50) }}</div>
                        @endif
                    </td>
                    <td><span class="badge bg-secondary">{{ $food->category }}</span></td>
                    <td class="text-end">Rp {{ number_format($food->price, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if ($food->stock > 10)
                            <span class="badge bg-success">{{ $food->stock }} porsi</span>
                        @elseif ($food->stock > 0)
                            <span class="badge bg-warning text-dark">Sisa {{ $food->stock }}</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('foods.edit', $food->id) }}" class="btn btn-sm btn-outline-warning">Ubah</a>
                        <a href="{{ route('foods.show', $food->id) }}" class="btn btn-sm btn-outline-info">Detail</a>

                        <form action="{{ route('foods.destroy', $food->id) }}" method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus menu &quot;{{ addslashes($food->name) }}&quot;?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada menu yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $foods->links() }}
</div>

@endsection