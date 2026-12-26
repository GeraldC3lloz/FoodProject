<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu    = Food::count();
        $menuHabis    = Food::where('stock', 0)->count();
        $nilaiStok    = Food::sum(DB::raw('price * stock'));
        $menuTerhapus = Food::onlyTrashed()->count();

        // Rekap per kategori tanpa tabel kategori terpisah
        $perKategori = Food::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        // Menu yang stoknya hampir habis
        $stokRendah = Food::where('stock', '<', 5)
            ->orderBy('stock')
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'totalMenu', 'menuHabis', 'nilaiStok', 'menuTerhapus', 'perKategori', 'stokRendah'
        ));
    }
}