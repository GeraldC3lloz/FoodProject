@extends('main')

@section('title', 'Data Menu Terhapus')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 mb-0">Data Menu Terhapus</h2>
        <p class="text-muted small mb-0">Data di bawah ini masih tersimpan dan bisa dipulihkan.</p>
    </div>
    <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Aktif</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Dihapus Pada</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($foods as $food)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><del class="text-muted">{{ $food->name }}</del></td>
                <td>{{ $food->category }}</td>
                <td><span class="badge bg-secondary">{{ $food->deleted_at->format('d/m/Y H:i') }}</span></td>
                <td class="text-center">
                    <form action="{{ route('foods.restore', $food->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button class="btn btn-sm btn-outline-success">Pulihkan</button>
                    </form>

                    <form action="{{ route('foods.forceDelete', $food->id) }}" method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Hapus PERMANEN? Data tidak bisa dikembalikan!')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-4 text-muted">Tidak ada data yang terhapus.</td></tr>
        @endforelse
        </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $foods->links() }}</div>

@endsection