<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Produk::with('kategori', 'suplaer')->get();
        return response()->json($produks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:produks,code',
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'suplaer_id' => 'required|exists:suplaers,id'
        ]);

        $produk = Produk::create($request->all());

        return response()->json($produk, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        return response()->json($produk->load('kategori', 'suplaer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'code' => 'required|unique:produks,code,' . $produk->id,
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'suplaer_id' => 'required|exists:suplaers,id'
        ]);

        $produk->update($request->all());

        return response()->json($produk);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        try {
            $produk->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'Produk ini tidak dapat dihapus karena memiliki transaksi terkait.'], 409);
        }

        return response()->json(null, 204);
    }
}
