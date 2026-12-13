<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = Kategori::all();
        return response()->json($kategoris);   
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:kategoris,code',
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
        ]);

        $kategori = Kategori::create($request->all());

        return response()->json($kategori, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        return response()->json($kategori);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'code' => 'required|unique:kategoris,code,' . $kategori->id,
            'nama_kategori' => 'required',
            'deskripsi' => 'required',
        ]);

        $kategori->update($request->all());

        return response()->json($kategori);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
       
    try {
        $kategori->delete();
    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'message' => 'Kategori masih dipakai produk, tidak bisa dihapus',
        ], 409);
    }

    return response()->json(null, 204);
}
    }

