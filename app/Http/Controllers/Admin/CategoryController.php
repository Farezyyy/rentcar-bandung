<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Daftar semua kategori beserta jumlah mobil yang memakainya.
     * withCount('cars') menambah kolom "cars_count" hasil subquery COUNT,
     * jadi tidak perlu query tambahan per baris (menghindari N+1).
     */
    public function index(): View
    {
        $kategori = Category::withCount('cars')
            ->orderBy('nama')
            ->paginate(10);

        return view('admin.categories.index', compact('kategori'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Category $category): View
    {
        // withCount supaya halaman detail tidak menampilkan angka 0 yang salah
        $category->loadCount('cars');

        return view('admin.categories.show', ['kategori' => $category]);
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', ['kategori' => $category]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        // ignore($category->id) wajib: tanpa ini, menyimpan tanpa mengubah nama
        // akan dianggap duplikat oleh aturan unique.
        $data = $request->validate($this->aturan($category), $this->pesan());

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Foreign key cars.category_id memakai restrict, jadi hapus akan gagal
        // dengan error SQL. Lebih ramah: cek dulu dan beri pesan.
        $jumlahMobil = $category->cars()->count();

        if ($jumlahMobil > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', "Kategori \"{$category->nama}\" tidak bisa dihapus karena masih dipakai {$jumlahMobil} mobil.");
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    /**
     * Aturan validasi dipakai bersama oleh store() dan update().
     * Saat update, baris yang sedang diubah dikecualikan dari cek unik.
     */
    private function aturan(?Category $kategori = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:50', Rule::unique('categories', 'nama')->ignore($kategori?->id)],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 50 karakter.',
            'nama.unique' => 'Nama kategori sudah ada.',
            'deskripsi.max' => 'Deskripsi maksimal 255 karakter.',
        ];
    }
}
