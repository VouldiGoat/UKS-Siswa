<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    // Menampilkan seluruh data kunjungan
    public function index(Request $request)
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        // Pencarian berdasarkan keluhan, siswa, atau obat
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('keluhan', 'like', "%{$search}%")

                    ->orWhereHas('siswa', function ($siswa) use ($search) {
                        $siswa->where('nama', 'like', "%{$search}%");
                    })

                    ->orWhereHas('obat', function ($obat) use ($search) {
                        $obat->where('nama_obat', 'like', "%{$search}%");
                    });

            });
        }

        $kunjungans = $query
            ->orderBy('tanggal_kunjungan', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('kunjungans'));
    }

    // Menampilkan form tambah kunjungan
    public function create()
    {
        $siswas = Siswa::orderBy('nama', 'asc')->get();

        $obats = Obat::orderBy('nama_obat', 'asc')->get();

        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    // Menyimpan data kunjungan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {

            // Mengambil data obat dan mengunci stoknya
            $obat = Obat::where('id', $validated['obat_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan stok mencukupi
            if ($obat->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => 'Jumlah obat melebihi stok yang tersedia!',
                ]);
            }

            // Menyimpan data kunjungan
            Kunjungan::create($validated);

            // Mengurangi stok sesuai jumlah obat yang diberikan
            $obat->decrement(
                'jumlah_stok',
                $validated['jumlah_obat']
            );
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan!');
    }

    // Menampilkan form edit kunjungan
    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $siswas = Siswa::orderBy('nama', 'asc')->get();

        $obats = Obat::orderBy('nama_obat', 'asc')->get();

        return view('kunjungan.edit', compact(
            'kunjungan',
            'siswas',
            'obats'
        ));
    }

    // Memperbarui data kunjungan
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $id) {

            // Mengunci data kunjungan
            $kunjungan = Kunjungan::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil obat lama
            $obatLama = Obat::where('id', $kunjungan->obat_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Jika obat yang dipilih masih sama
            if ($kunjungan->obat_id == $validated['obat_id']) {

                // Stok saat ini ditambah jumlah yang dahulu dipakai
                $stokTersedia = $obatLama->jumlah_stok
                    + $kunjungan->jumlah_obat;

                // Periksa stok untuk jumlah terbaru
                if ($stokTersedia < $validated['jumlah_obat']) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => 'Stok obat tidak mencukupi!',
                    ]);
                }

                // Menghitung selisih jumlah obat
                $selisih = $validated['jumlah_obat']
                    - $kunjungan->jumlah_obat;

                if ($selisih > 0) {
                    $obatLama->decrement('jumlah_stok', $selisih);
                } elseif ($selisih < 0) {
                    $obatLama->increment('jumlah_stok', abs($selisih));
                }

            } else {

                // Mengambil data obat baru
                $obatBaru = Obat::where('id', $validated['obat_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                // Periksa stok obat baru
                if ($obatBaru->jumlah_stok < $validated['jumlah_obat']) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => 'Stok obat pengganti tidak mencukupi!',
                    ]);
                }

                // Kembalikan stok obat lama
                $obatLama->increment(
                    'jumlah_stok',
                    $kunjungan->jumlah_obat
                );

                // Kurangi stok obat baru
                $obatBaru->decrement(
                    'jumlah_stok',
                    $validated['jumlah_obat']
                );
            }

            // Memperbarui data kunjungan
            $kunjungan->update($validated);
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui!');
    }

    // Menghapus data kunjungan
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $kunjungan = Kunjungan::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil obat yang digunakan
            $obat = Obat::where('id', $kunjungan->obat_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengembalikan stok obat
            $obat->increment(
                'jumlah_stok',
                $kunjungan->jumlah_obat
            );

            // Menghapus data kunjungan
            $kunjungan->delete();
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus!');
    }
}
