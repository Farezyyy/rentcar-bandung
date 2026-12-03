<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CarController extends Controller
{
    private const PER_HALAMAN = 10;

    /**
     * Daftar mobil + pencarian (merek/nama/plat) + pagination.
     * withQueryString() menjaga kata kunci tetap ada saat pindah halaman.
     */
    public function index(Request $request): View
    {
        $kata = trim((string) $request->query('q'));

        $mobil = Car::with('category')
            ->cari($kata)
            ->orderBy('merek')
            ->orderBy('nama')
            ->paginate(self::PER_HALAMAN)
            ->withQueryString();

        return view('admin.cars.index', compact('mobil', 'kata'));
    }

    public function create(): View
    {
        return view('admin.cars.create', ['kategori' => $this->daftarKategori()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        // store('mobil', 'public') menyimpan ke storage/app/public/mobil dengan
        // nama file acak, lalu mengembalikan path relatifnya untuk disimpan di DB.
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        $mobil = Car::create($data);

        return redirect()
            ->route('admin.cars.show', $mobil)
            ->with('success', 'Mobil berhasil ditambahkan.');
    }

    public function show(Car $car): View
    {
        $car->load('category');

        return view('admin.cars.show', ['mobil' => $car]);
    }

    public function edit(Car $car): View
    {
        return view('admin.cars.edit', [
            'mobil' => $car,
            'kategori' => $this->daftarKategori(),
        ]);
    }

    public function update(Request $request, Car $car): RedirectResponse
    {
        $data = $request->validate($this->aturan($car), $this->pesan());

        if ($request->hasFile('foto')) {
            // Hapus file lama supaya folder storage tidak menumpuk file yatim,
            // tetapi jangan hapus kalau isinya kebetulan sama.
            if ($car->foto) {
                Storage::disk('public')->delete($car->foto);
            }

            $data['foto'] = $request->file('foto')->store('mobil', 'public');
        }

        $car->update($data);

        return redirect()
            ->route('admin.cars.show', $car)
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function destroy(Car $car): RedirectResponse
    {
        // FK rentals.car_id memakai restrict: mobil yang punya riwayat rental
        // tidak boleh dihapus, cukup diubah statusnya jadi "perawatan".
        $jumlahRental = $car->rentals()->count();

        if ($jumlahRental > 0) {
            return redirect()
                ->route('admin.cars.index')
                ->with('error', "Mobil {$car->merek} {$car->nama} tidak bisa dihapus karena punya {$jumlahRental} riwayat rental.");
        }

        if ($car->foto) {
            Storage::disk('public')->delete($car->foto);
        }

        $car->delete();

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Mobil berhasil dihapus.');
    }

    private function daftarKategori()
    {
        return Category::orderBy('nama')->get();
    }

    private function aturan(?Car $mobil = null): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'merek' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:80'],
            'plat_nomor' => ['required', 'string', 'max:15', Rule::unique('cars', 'plat_nomor')->ignore($mobil?->id)],
            'tahun' => ['required', 'integer', 'digits:4', 'min:1990', 'max:'.now()->year],
            'transmisi' => ['required', Rule::in(['manual', 'automatic'])],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:20'],
            'harga_per_hari' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', Rule::in(Car::STATUS)],
        ];
    }

    private function pesan(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'merek.required' => 'Merek wajib diisi.',
            'merek.max' => 'Merek maksimal 50 karakter.',
            'nama.required' => 'Nama mobil wajib diisi.',
            'nama.max' => 'Nama mobil maksimal 80 karakter.',
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.max' => 'Plat nomor maksimal 15 karakter.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar.',
            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.digits' => 'Tahun harus 4 angka.',
            'tahun.min' => 'Tahun minimal 1990.',
            'tahun.max' => 'Tahun tidak boleh melebihi tahun sekarang.',
            'transmisi.required' => 'Transmisi wajib dipilih.',
            'transmisi.in' => 'Transmisi harus manual atau automatic.',
            'kapasitas.required' => 'Kapasitas wajib diisi.',
            'kapasitas.min' => 'Kapasitas minimal 1 penumpang.',
            'kapasitas.max' => 'Kapasitas maksimal 20 penumpang.',
            'harga_per_hari.required' => 'Harga per hari wajib diisi.',
            'harga_per_hari.integer' => 'Harga per hari harus berupa angka.',
            'harga_per_hari.min' => 'Harga tidak boleh negatif.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak dikenali.',
        ];
    }
}
