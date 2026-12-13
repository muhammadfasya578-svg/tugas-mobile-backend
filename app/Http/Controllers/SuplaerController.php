<?php

namespace App\Http\Controllers;

use App\Models\Suplaer;
use Illuminate\Http\Request;

class SuplaerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suplaers = Suplaer::with('produks')->get();
        return response()->json($suplaers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $suplaer = Suplaer::create($request->all());
        return response()->json($suplaer, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Suplaer $suplaer)
    {
        $suplaer = Suplaer::with('produks')->find($suplaer->id);
        return response()->json($suplaer);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Suplaer $suplaer)
    {
        $suplaer->update($request->all());
        return response()->json($suplaer);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Suplaer $suplaer)
    {
        try {
            $suplaer->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'Suplaer ini tidak dapat dihapus karena memiliki produk terkait.'], 409);
        }
    }
}
