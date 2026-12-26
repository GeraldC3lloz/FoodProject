<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $query = Food::query();

        // Kalau ada kata kunci pencarian, saring berdasarkan nama
        if ($request->filled('cari')) {
            $query->where('name', 'LIKE', '%' . $request->cari . '%');
        }

        // Kalau ada filter kategori, saring juga
        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        // withQueryString: kata kunci tidak hilang saat pindah halaman
        $foods = $query->latest()->paginate(10)->withQueryString();

        return view('foods.index', compact('foods'));
    }

    public function show(Food $food)
    {
        // Muat relasi sekaligus (eager loading), bukan satu kueri per bahan
        $food->load('ingredients');

        return view('foods.show', compact('food'));
    }

    public function create()
    {
        return view('foods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name'        => 'required|min:3|max:100',
                'category'    => 'required|in:Makanan,Minuman,Snack,Dessert',
                'price'       => 'required|numeric|min:0',
                'stock'       => 'required|integer|min:0',
                'description' => 'nullable|max:500',
            ],
            [
                'name.required'     => 'Nama makanan wajib diisi.',
                'name.min'          => 'Nama makanan minimal :min karakter.',
                'name.max'          => 'Nama makanan maksimal :max karakter.',
                'category.required' => 'Kategori wajib dipilih.',
                'category.in'       => 'Kategori yang dipilih tidak dikenal.',
                'price.required'    => 'Harga wajib diisi.',
                'price.numeric'     => 'Harga harus berupa angka, tanpa titik atau koma.',
                'price.min'         => 'Harga tidak boleh negatif.',
                'stock.required'    => 'Stok wajib diisi.',
                'stock.integer'     => 'Stok harus berupa angka bulat.',
                'stock.min'         => 'Stok tidak boleh negatif.',
                'description.max'   => 'Deskripsi maksimal :max karakter.',
            ]
        );

        Food::create($validated);

        return redirect()->route('foods.index')
                         ->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit(Food $food)
    {
        $food->load('ingredients');

        $ingredients = \App\Models\Ingredient::orderBy('name')->get();

        // [id_bahan => jumlah] untuk mengisi checkbox dan kotak angka
        $dipilih = $food->ingredients->mapWithKeys(function ($bahan) {
            return [$bahan->id => $bahan->pivot->quantity];
        });

        return view('foods.edit', compact('food', 'ingredients', 'dipilih'));
    }

    public function update(Request $request, Food $food)
    {
        $validated = $request->validate(
            [
                'name'         => 'required|min:3|max:100',
                'category'     => 'required|in:Makanan,Minuman,Snack,Dessert',
                'price'        => 'required|numeric|min:0',
                'stock'        => 'required|integer|min:0',
                'description'  => 'nullable|max:500',
                'ingredients'  => 'array',
                'ingredients.*' => 'exists:ingredients,id',
                'quantity'     => 'array',
                'quantity.*'   => 'integer|min:0',
            ],
            [
                'name.required'      => 'Nama makanan wajib diisi.',
                'name.min'           => 'Nama makanan minimal :min karakter.',
                'category.required'  => 'Kategori wajib dipilih.',
                'price.required'     => 'Harga wajib diisi.',
                'price.numeric'      => 'Harga harus berupa angka, tanpa titik atau koma.',
                'stock.integer'      => 'Stok harus berupa angka bulat.',
                'ingredients.*.exists' => 'Bahan yang dipilih tidak dikenal.',
                'quantity.*.integer' => 'Jumlah bahan harus angka bulat.',
                'quantity.*.min'     => 'Jumlah bahan tidak boleh negatif.',
            ]
        );

        // Keluarkan bahan dari data kolom foods
        $bahan = $request->input('ingredients', []);
        $jumlah = $request->input('quantity', []);
        unset($validated['ingredients'], $validated['quantity']);

        $food->update($validated);

        // sync: tambah yang baru, perbarui yang ada, hapus yang tidak dicentang
        $data = collect($bahan)->mapWithKeys(function ($id) use ($jumlah) {
            return [$id => ['quantity' => (int) ($jumlah[$id] ?? 0)]];
        })->all();

        $food->ingredients()->sync($data);

        return redirect()->route('foods.index')
                        ->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Food $food)
    {
        $food->delete();

        return redirect()->route('foods.index')
                        ->with('success', 'Menu berhasil dihapus!');
    }

    public function trash()
    {
        $foods = Food::onlyTrashed()->latest('deleted_at')->paginate(10);

        return view('foods.trash', compact('foods'));
    }

    public function restore($id)
    {
        $food = Food::withTrashed()->findOrFail($id);
        $food->restore();

        return redirect()->route('foods.trash')
                        ->with('success', 'Menu berhasil dipulihkan!');
    }

    public function forceDelete($id)
    {
        $food = Food::withTrashed()->findOrFail($id);
        $food->forceDelete();

        return redirect()->route('foods.trash')
                        ->with('success', 'Menu dihapus permanen!');
    }

    public function export()
    {
        $nama_berkas = 'menu-warung-puede-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $keluaran = fopen('php://output', 'w');

            // Baris judul kolom HARUS yang pertama
            fputcsv($keluaran, ['ID', 'Nama', 'Kategori', 'Harga', 'Stok', 'Deskripsi']);

            Food::query()->chunk(200, function ($foods) use ($keluaran) {
                foreach ($foods as $food) {
                    fputcsv($keluaran, [
                        $food->id,
                        $food->name,
                        $food->category,
                        $food->price,
                        $food->stock,
                        $food->description,
                    ]);
                }
            });

            fclose($keluaran);
        }, $nama_berkas, ['Content-Type' => 'text/csv']);
    }

}