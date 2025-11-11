<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    /**
     * Menampilkan semua produk dengan pagination
     */
    public function index()
    {
        // Ambil semua produk beserta user yang menambahnya
        $produks = Produk::with('user')->paginate(5);
        return view('produk.index', compact('produks'));
    }

    /**
     * Menyimpan produk baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama'  => 'required|string|min:3|max:100',
            'harga' => 'required|numeric|min:1',
            'stok'  => 'required|integer|min:0',
        ]);

        // Simpan produk baru (terkait dengan user login)
        Produk::create([
            'nama'    => $validated['nama'],
            'harga'   => $validated['harga'],
            'stok'    => $validated['stok'],
            'user_id' => Auth::id(), // relasi user yang menambahkan produk
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Update produk yang sudah ada
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'nama'  => 'required|string|min:3|max:100',
            'harga' => 'required|numeric|min:1',
            'stok'  => 'required|integer|min:0',
        ]);

        // Cari produk berdasarkan ID
        $produk = Produk::findOrFail($id);

        // Update data
        $produk->update($validated);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Hapus produk berdasarkan ID
     */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
