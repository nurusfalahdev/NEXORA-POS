<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Models\Nota_items;
use Illuminate\Http\Request;

class Datanotacontroller extends Controller
{
    public function index(Request $request)
    {
        $data = Nota_items::with('product', 'nota')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data nota items berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        // Ambil informasi utama nota
        $nota = Nota::with('customer')->findOrFail($id);

        // Ambil detail barang berdasarkan nota_id
        $items = Nota_items::with('product')
            ->where('nota_id', $id)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'nota' => $nota,
                'items' => $items
            ]
        ]);
    }
}
