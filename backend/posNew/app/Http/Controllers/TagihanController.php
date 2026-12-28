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

    public function destroy($id)
    {
        $tagihan = Tagihan::find($id);

        if (!$tagihan) {
            return response()->json([
                'success' => false,
                'message' => 'Nota tidak ditemukan',
            ], 404);
        }

        try {
            DB::transaction(function () use ($tagihan) {
                // hapus detail nota
                $tagihan->tagihan_items()->delete(); // tagihan_items nama class di tagihan model

                // hapus nota
                $tagihan->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Nota tagihan berhasil dihapus',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus nota',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $req, $id)
    {
        // Cari tagihan
        $tagihan = Tagihan::find($id);

        if (!$tagihan) {
            return response()->json([
                'success' => false,
                'message' => 'Data tagihan tidak ditemukan',
            ], 404);
        }

        // Validasi data
        $validated = $req->validate([
            'no_nota' => 'required|string',
            'tanggal' => 'required|date',
            'customer_id' => 'required|integer|exists:customer,id',
            'keterangan' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.kode' => 'nullable|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {

            $hasil = DB::transaction(function () use ($validated, $tagihan) {

                // UPDATE DATA UTAMA TAGIHAN
                $tagihan->update([
                    'no_nota' => $validated['no_nota'],
                    'tanggal' => $validated['tanggal'],
                    'customer_id' => $validated['customer_id'],
                    'keterangan' => $validated['keterangan'],
                ]);

                // HAPUS DETAIL PRODUK LAMA
                Tagihan_items::where('tagihan_id', $tagihan->id)->forceDelete();

                $total = 0;

                // SIMPAN DETAIL PRODUK BARU
                foreach ($validated['items'] as $item) {

                    // Ambil produk dari database
                    $produk = Products::findOrFail($item['product_id']);

                    // Ambil harga dari database
                    $harga = (float) (
                        $produk->harga ?? $produk->Harga ?? 0
                    );

                    $qty = (int) $item['qty'];

                    // Hitung subtotal
                    $subtotal = $harga * $qty;

                    // Simpan detail produk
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

                // UPDATE TOTAL TAGIHAN
                $tagihan->update([
                    'total' => $total,
                ]);

                // Ambil data terbaru
                return Tagihan::with([
                    'customer',
                ])->findOrFail($tagihan->id);
            });

            return response()->json([
                'success' => true,
                'message' => 'Tagihan berhasil diperbarui',
                'data' => $hasil,
            ], 200);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui tagihan',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
}
