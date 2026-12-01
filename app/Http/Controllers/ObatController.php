<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    // Menampilkan seluruh data obat
    public function index(Request $request)
    {
        $query = Obat::query();

        // Pencarian nama dan kategori obat
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $obats = $query->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('obat.index', compact('obats'));
    }

    // Menampilkan form tambah obat
    public function create()
    {
        return view('obat.create');
    }

    // Menyimpan data obat
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'tanggal_kadaluarsa' => 'nullable|date',
        ]);

        Obat::create($validated);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan!');
    }

    // Menampilkan form edit obat
    public function edit($id)
    {
        $obat = Obat::findOrFail($id);

        return view('obat.edit', compact('obat'));
    }

    // Memperbarui data obat
    public function update(Request $request, $id)
    {
        $obat = Obat::findOrFail($id);

        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'tanggal_kadaluarsa' => 'nullable|date',
        ]);

        $obat->update($validated);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui!');
    }

    // Menghapus data obat
    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);

        // Periksa apakah obat sudah digunakan dalam kunjungan
        if ($obat->kunjungan()->exists()) {
            return redirect()
                ->route('obat.index')
                ->with('error', 'Obat tidak bisa dihapus karena sudah digunakan dalam kunjungan!');
        }

        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus!');
    }
}
