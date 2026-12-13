<?php

namespace App\Http\Controllers;

use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $metodePembayarans = MetodePembayaran::with('transaksi')->get();
        return response()->json($metodePembayarans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $metodePembayaran = MetodePembayaran::create($request->all());
        return response()->json($metodePembayaran, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MetodePembayaran $metodePembayaran)
    {
        $metodePembayaran = MetodePembayaran::with('transaksi')->find($metodePembayaran->id);
        return response()->json($metodePembayaran);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MetodePembayaran $metodePembayaran)
    {
        $metodePembayaran->update($request->all());
        return response()->json($metodePembayaran);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MetodePembayaran $metodePembayaran)
    {
        try{
            $metodePembayaran->delete();
        }catch(\Illuminate\Database\QueryException $e){
            return response()->json(['error' => 'Metode Pembayaran ini tidak dapat dihapus karena memiliki transaksi terkait.'], 409);
        }

        return response()->json(null, 204);
    }
}
