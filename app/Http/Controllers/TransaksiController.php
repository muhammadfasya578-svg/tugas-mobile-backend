<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        return Transaksi::with(['produk', 'metodePembayaran'])->latest('id')->get();
    }

    public function show($id)
    {
        return Transaksi::with(['produk', 'metodePembayaran'])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'metode_pembayaran_id' => 'required|exists:metode_pembayarans,id',
            'jumlah' => 'required|integer|min:1',
            'dibayar' => 'required|integer|min:0',
            'catatan' => 'nullable|string',
        ]);

        $total = (int) Produk::findOrFail($data['produk_id'])->harga * $data['jumlah'];

        if ($data['dibayar'] < $total) {
            return response()->json(['message' => "Uang kurang, total {$total}"], 422);
        }

        return response()->json(Transaksi::create($data + [
            'code' => 'TRX-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
            'total_harga' => $total,
            'kembalian' => $data['dibayar'] - $total,
        ]), 201);
    }
}
