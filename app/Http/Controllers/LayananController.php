<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

// Controller untuk mengelola layanan laundry
class LayananController extends Controller
{
    // Menampilkan seluruh data layanan
    public function index()
    {
        $layanans = Layanan::all();

        return view('layanan.index', compact('layanans'));
    }

    // Menampilkan form tambah layanan
    public function create()
    {
        return view('layanan.create');
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga_per_kg' => 'required|integer|min:1',
            'estimasi' => 'required|string|max:255',
        ]);

        Layanan::create($request->all());

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Menampilkan form edit layanan
    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    // Memperbarui data layanan
    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'harga_per_kg' => 'required|integer|min:1',
            'estimasi' => 'required|string|max:255',
        ]);

        $layanan->update($request->all());

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    // Menghapus layanan
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
