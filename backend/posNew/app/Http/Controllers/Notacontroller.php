<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Nota;
use App\Models\Nota_items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Notacontroller extends Controller
{
    public function index(Request $request)
    {
        $nota = Nota::with('customer')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data nota berhasil diambil',
            'data' => $nota
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_nota' => 'required|string|unique:notas,no_nota',
            'tanggal' => 'required|date',
            'customer_id' => 'required',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.kode' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            $nota = DB::transaction(function () use ($request) {

                // SIMPAN INFORMASI NOTA
                $nota = Nota::create([
                    'no_nota' => $request->no_nota,
                    'tanggal' => $request->tanggal,
                    'customer_id' => $request->customer_id,
                    'keterangan' => $request->keterangan,
                    'total' => 0,
                ]);

                $total = 0;

                // SIMPAN DETAIL BARANG
                foreach ($request->items as $item) {

                    $produk = Products::findOrFail($item['product_id']);

                    // Ambil harga produk
                    $harga = $produk->harga ?? $produk->Harga ?? 0;

                    $qty = (int) $item['qty'];

                    // Hitung subtotal
                    $subtotal = (float) $harga * $qty;

                    // Simpan ke tabel nota_items
                    Nota_items::create([
                        'nota_id' => $nota->id,
                        'product_id' => $produk->id,
                        'kode' => $produk->kode,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ]);

                    // Tambahkan ke total nota
                    $total += $subtotal;
                }

                // UPDATE TOTAL NOTA
                $nota->update([
                    'total' => $total,
                ]);

                return $nota;
            });

            return response()->json([
                'success' => true,
                'message' => 'Nota berhasil disimpan',
                'data' => $nota,
            ], 201);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan nota',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $nota = Nota::find($id);

        if (!$nota) {
            return response()->json([
                'success' => false,
                'message' => 'Nota tidak ditemukan',
            ], 404);
        }

        try {
            DB::transaction(function () use ($nota) {
                // Hapus detail nota
                $nota->items()->delete();

                // Hapus nota
                $nota->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Nota berhasil dihapus',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus nota',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $nota = Nota::find($id);

        if (!$nota) {
            return response()->json([
                'success' => false,
                'message' => 'Nota tidak ditemukan',
            ], 404);
        }

        $request->validate([
            'no_nota' => 'required|string|unique:notas,no_nota,' . $nota->id,
            'tanggal' => 'required|date',
            'customer_id' => 'required',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.kode' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request, $nota) {

                // UPDATE INFORMASI NOTA
                $nota->update([
                    'no_nota' => $request->no_nota,
                    'tanggal' => $request->tanggal,
                    'customer_id' => $request->customer_id,
                    'keterangan' => $request->keterangan,
                    // total akan dihitung ulang nanti
                ]);

                // HAPUS DETAIL BARANG LAMA SECARA FISIK
                DB::table('nota_items')
                    ->where('nota_id', $nota->id)
                    ->delete();

                $total = 0;

                // SIMPAN DETAIL BARANG BARU
                foreach ($request->items as $item) {

                    $produk = Products::findOrFail($item['product_id']);

                    // Ambil harga produk
                    $harga = $produk->harga ?? $produk->Harga ?? 0;

                    $qty = (int) $item['qty'];

                    // Hitung subtotal
                    $subtotal = (float) $harga * $qty;

                    // Simpan ke tabel nota_items
                    Nota_items::create([
                        'nota_id' => $nota->id,
                        'product_id' => $produk->id,
                        'kode' => $produk->kode,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ]);

                    // Tambahkan ke total nota
                    $total += $subtotal;
                }

                // UPDATE TOTAL NOTA
                $nota->update([
                    'total' => $total,
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Nota berhasil diperbarui',
                'data' => $nota,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui nota',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
