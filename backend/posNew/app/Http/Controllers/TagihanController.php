<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Products;
use App\Models\Nota;
use App\Models\Nota_items;
use App\Models\Tagihan;
use App\Models\Tagihan_items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function index()
    {
        $data = Tagihan::with('customer')->get();
        return response()->json([
            'success' => true,
            'message' => 'Data penjualan berhasil diambil',
            'data' => $data
        ], 200);
    }

    public function store(Request $req)
    {
        $req->validate([
            'no_nota' => 'required|string',
            'tanggal' => 'required|date',
            'customer_id' => 'required|integer|exists:customer,id',
            'keterangan' => 'required|string',
            'total' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            $tagihan = DB::transaction(function () use ($req) {

                $tagihan = Tagihan::create([
                    'no_nota' => $req->no_nota,
                    'tanggal' => $req->tanggal,
                    'customer_id' => $req->customer_id,
                    'keterangan' => $req->keterangan,
                    'total' => 0,
                ]);

                $total = 0;

                foreach ($req->items as $item) {

                    $produk = Products::findOrFail($item['product_id']);

                    // Ambil harga langsung dari tabel products
                    $harga = (float) DB::table('products')
                        ->where('id', $item['product_id'])
                        ->value('harga');

                    $qty = (int) $item['qty'];

                    // Hitung subtotal
                    $subtotal = $harga * $qty;

                    Tagihan_items::create([
                        'tagihan_id' => $tagihan->id,
                        'product_id' => $produk->id,
                        'kode' => $produk->kode,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ]);

                    $total += $subtotal;
                }

                // Simpan total akhir
                $tagihan->update([
                    'total' => $total,
                ]);

                return $tagihan;
            });

            return response()->json([
                'success' => true,
                'message' => 'Tagihan berhasil disimpan',
                'data' => $tagihan,
            ], 201);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan tagihan',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
