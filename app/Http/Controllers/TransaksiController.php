<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

// Controller untuk mengelola transaksi laundry
class TransaksiController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksi::with('layanan')->latest()->get();

        return view('transaksi.index', compact('transaksis'));
    }

    // Menampilkan form tambah transaksi
    public function create()
    {
        $layanans = Layanan::all();

        return view('transaksi.create', compact('layanans'));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'layanan_id' => 'required|exists:layanans,id',
            'berat' => 'required|numeric|min:0.1',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $totalHarga = $layanan->harga_per_kg * $request->berat;

        Transaksi::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'layanan_id' => $request->layanan_id,
            'berat' => $request->berat,
            'total_harga' => $totalHarga,
            'status' => 'Masuk',
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    // Menampilkan form edit transaksi
    public function edit(Transaksi $transaksi)
    {
        $layanans = Layanan::all();

        return view('transaksi.edit', compact('transaksi', 'layanans'));
    }

    // Memperbarui data transaksi
    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'layanan_id' => 'required|exists:layanans,id',
            'berat' => 'required|numeric|min:0.1',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $totalHarga = $layanan->harga_per_kg * $request->berat;

        $transaksi->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp' => $request->no_hp,
            'layanan_id' => $request->layanan_id,
            'berat' => $request->berat,
            'total_harga' => $totalHarga,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    // Mengubah status transaksi
    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:Masuk,Diproses,Selesai',
        ]);

        $transaksi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Status laundry berhasil diperbarui.');
    }

    // Menghapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
