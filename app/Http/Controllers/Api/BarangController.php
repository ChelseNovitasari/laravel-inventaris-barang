<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * GET /api/barangs - Ambil semua data barang
     */
    public function index()
    {
        $barangs = Barang::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data barang berhasil diambil',
            'data'    => $barangs,
        ], 200);
    }

    /**
     * POST /api/barangs - Tambah data barang baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'        => 'required|string|max:50|unique:barangs,kode',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'jumlah'      => 'required|integer|min:0',
            'kondisi'     => 'required|string|max:100',
        ], [
            'kode.required'        => 'Kode barang wajib diisi.',
            'kode.unique'          => 'Kode barang sudah digunakan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori.required'    => 'Kategori wajib diisi.',
            'jumlah.required'      => 'Jumlah wajib diisi.',
            'jumlah.integer'       => 'Jumlah harus berupa angka bulat.',
            'kondisi.required'     => 'Kondisi wajib diisi.',
        ]);

        $barang = Barang::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil ditambahkan',
            'data'    => $barang,
        ], 201);
    }

    /**
     * GET /api/barangs/{id} - Ambil detail 1 barang berdasarkan ID
     */
    public function show($id)
    {
        $barang = Barang::find($id);

        if (! $barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data barang berhasil diambil',
            'data'    => $barang,
        ], 200);
    }

    /**
     * PUT /api/barangs/{id} - Update data barang berdasarkan ID
     */
    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);

        if (! $barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'kode'        => 'sometimes|required|string|max:50|unique:barangs,kode,' . $barang->id,
            'nama_barang' => 'sometimes|required|string|max:255',
            'kategori'    => 'sometimes|required|string|max:100',
            'jumlah'      => 'sometimes|required|integer|min:0',
            'kondisi'     => 'sometimes|required|string|max:100',
        ]);

        $barang->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diperbarui',
            'data'    => $barang,
        ], 200);
    }

    /**
     * DELETE /api/barangs/{id} - Hapus data barang berdasarkan ID
     */
    public function destroy($id)
    {
        $barang = Barang::find($id);

        if (! $barang) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        $barang->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil dihapus.',
        ], 200);
    }
}
