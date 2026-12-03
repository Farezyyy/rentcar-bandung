<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const PER_HALAMAN = 9;

    /**
     * Landing page sekaligus katalog mobil.
     *
     * Semua filter dibaca dari query string (?kategori=2&transmisi=automatic&harga_max=500000).
     * Nilai yang tidak masuk akal diabaikan, bukan ditolak dengan error, karena
     * halaman ini publik dan URL bisa diketik bebas oleh pengunjung.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $kategoriId = $request->integer('kategori') ?: null;

        $transmisi = in_array($request->query('transmisi'), ['manual', 'automatic'], true)
            ? $request->query('transmisi')
            : null;

        $hargaMin = $request->filled('harga_min') ? max(0, $request->integer('harga_min')) : null;
        $hargaMax = $request->filled('harga_max') ? max(0, $request->integer('harga_max')) : null;

        $kapasitas = $request->integer('kapasitas') ?: null;

        $mobil = Car::with('category')
            ->cari($q) // scope di model: merek / nama / plat nomor
            ->when($kategoriId, fn ($query) => $query->where('category_id', $kategoriId))
            ->when($transmisi, fn ($query) => $query->where('transmisi', $transmisi))
            ->when($hargaMin !== null, fn ($query) => $query->where('harga_per_hari', '>=', $hargaMin))
            ->when($hargaMax !== null, fn ($query) => $query->where('harga_per_hari', '<=', $hargaMax))
            ->when($kapasitas, fn ($query) => $query->where('kapasitas', '>=', $kapasitas))
            ->orderBy('harga_per_hari')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('home.index', [
            'mobil' => $mobil,
            'kategori' => Category::orderBy('nama')->get(),
            'filter' => [
                'q' => $q,
                'kategori' => $kategoriId,
                'transmisi' => $transmisi,
                'harga_min' => $request->query('harga_min'),
                'harga_max' => $request->query('harga_max'),
                'kapasitas' => $kapasitas,
            ],
        ]);
    }

    /**
     * Detail satu mobil. Route model binding: {car} otomatis dicari berdasarkan id,
     * kalau tidak ada Laravel mengembalikan 404.
     */
    public function show(Car $car): View
    {
        $car->load('category');

        return view('home.show', ['mobil' => $car]);
    }
}
