@extends('main')

@section('title', 'Ubah Menu')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Ubah Menu: {{ $food->name }}</h2>
            <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terdapat {{ $errors->count() }} kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('foods.update', $food->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Makanan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               value="{{ old('name', $food->name) }}"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category" id="category"
                                class="form-select @error('category') is-invalid @enderror">
                            @foreach (['Makanan', 'Minuman', 'Snack', 'Dessert'] as $kat)
                                <option value="{{ $kat }}"
                                    {{ old('category', $food->category) == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price"
                                   value="{{ old('price', $food->price) }}"
                                   class="form-control @error('price') is-invalid @enderror">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock"
                                   value="{{ old('stock', $food->stock) }}"
                                   class="form-control @error('stock') is-invalid @enderror">
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $food->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <hr>
                    <h3 class="h6">Bahan yang dipakai</h3>
                    <p class="text-muted small">Centang bahan, lalu isi jumlahnya dalam gram.</p>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr><th style="width:60px">Pakai</th><th>Bahan</th><th style="width:160px">Jumlah (gram)</th></tr>
                            </thead>
                            <tbody>
                            @foreach ($ingredients as $bahan)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ingredients[]" value="{{ $bahan->id }}"
                                            {{ $dipilih->has($bahan->id) ? 'checked' : '' }}>
                                    </td>
                                    <td>{{ $bahan->name }}</td>
                                    <td>
                                        <input type="number" name="quantity[{{ $bahan->id }}]"
                                            value="{{ $dipilih->get($bahan->id, 0) }}"
                                            class="form-control form-control-sm" min="0">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                        <button type="submit" class="btn btn-warning px-4">Simpan Perubahan</button>
                        <a href="{{ route('foods.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection
