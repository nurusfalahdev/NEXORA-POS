<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Tagihan_items;
use Illuminate\Http\Request;

class DatatagihanController extends Controller
{
    public function index()
    {
        $data = Tagihan_items::with(['tagihan', 'product'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data detail tagihan berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function show($id)
    {
        try {
            $tagihan = Tagihan::with('customer')->findOrFail($id);

            if (!$tagihan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tagihan dengan ID ' . $id . ' tidak ditemukan'
                ], 404);
            }

            $items = Tagihan_items::with('product')
                ->where('tagihan_id', $id)
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data tagihan berhasil diambil',
                'data' => [
                    'tagihan' => $tagihan,
                    'items' => $items
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data tagihan',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
