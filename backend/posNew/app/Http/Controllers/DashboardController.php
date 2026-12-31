<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Customer;
use App\Models\Products;
use App\Models\Tagihan;

class DashboardController extends Controller
{
    // ==============================
    // DASHBOARD STATISTIK
    // ==============================

    public function index()
    {
        $totalTransaksi = Tagihan::count();

        $totalPendapatan = DB::table('tagihan')->sum('total');

        $totalCustomer = Customer::count();

        $totalProduk = Products::count();

        // 10 PRODUK TERLARIS
        $produkTerlaris = DB::table('tagihan_items')
            ->join('products', 'tagihan_items.product_id', '=', 'products.id')
            ->select(
                'products.kode',
                'products.nama',
                DB::raw('SUM(tagihan_items.qty) as jumlah_terjual'),
                DB::raw('SUM(tagihan_items.qty * products.harga) as total_penjualan')
            )
            ->groupBy('products.id', 'products.kode', 'products.nama')
            ->orderByDesc('jumlah_terjual')
            ->limit(10)
            ->get();

        // AKTIVITAS TRANSAKSI TERBARU
        $aktivitasPenjualan = DB::table('tagihan')
            ->select(
                'id',
                'created_at'
            )
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'jenis' => 'penjualan',
                    'judul' => 'Transaksi Baru',
                    'keterangan' => 'Tagihan #' . $item->id,
                    'waktu' => $item->created_at,
                ];
            });

        // AKTIVITAS PENGIRIMAN TERBARU
        $aktivitasPengiriman = DB::table('notas')
            ->select(
                'id',
                'created_at'
            )
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'jenis' => 'pengiriman',
                    'judul' => 'Pengiriman Baru',
                    'keterangan' => 'Nota #' . $item->id,
                    'waktu' => $item->created_at,
                ];
            });

        // GABUNGKAN AKTIVITAS
        $aktivitas = $aktivitasPenjualan
            ->merge($aktivitasPengiriman)
            ->sortByDesc('waktu')
            ->take(8)
            ->values();

        return response()->json([
            'total_transaksi' => $totalTransaksi,
            'total_pendapatan' => $totalPendapatan,
            'total_customer' => $totalCustomer,
            'total_produk' => $totalProduk,
            'produk_terlaris' => $produkTerlaris,
            'aktivitas' => $aktivitas,
        ]);
    }


    // ==============================
    // DATA GRAFIK
    // ==============================
    public function chartData(Request $request)
    {
        $periode = $request->query('periode', 'harian');

        $tanggal = $request->query('tanggal')
            ? Carbon::parse($request->query('tanggal'))
            : Carbon::today();

        // TENTUKAN RENTANG TANGGAL
        switch ($periode) {
            case 'mingguan':
                $mulai = $tanggal->copy()->startOfWeek();
                $selesai = $tanggal->copy()->endOfWeek();
                break;

            case 'bulanan':
                $mulai = $tanggal->copy()->startOfMonth();
                $selesai = $tanggal->copy()->endOfMonth();
                break;

            case 'tahunan':
                $mulai = $tanggal->copy()->startOfYear();
                $selesai = $tanggal->copy()->endOfYear();
                break;

            default:
                $mulai = $tanggal->copy()->startOfDay();
                $selesai = $tanggal->copy()->endOfDay();
                break;
        }

        // PRODUK TERJUAL
        $produkTerjual = DB::table('tagihan_items')
            ->join(
                'products',
                'tagihan_items.product_id',
                '=',
                'products.id'
            )
            ->whereBetween('tagihan_items.created_at', [
                $mulai,
                $selesai
            ])
            ->select(
                'products.nama',
                DB::raw('SUM(tagihan_items.qty) as total')
            )
            ->groupBy(
                'products.id',
                'products.nama'
            )
            ->orderByDesc('total')
            ->get();

        // PRODUK DIKIRIM
        $produkKirim = DB::table('nota_items')
            ->join(
                'products',
                'nota_items.product_id',
                '=',
                'products.id'
            )
            ->whereBetween('nota_items.created_at', [
                $mulai,
                $selesai
            ])
            ->select(
                'products.nama',
                DB::raw('SUM(nota_items.qty) as total')
            )
            ->groupBy(
                'products.id',
                'products.nama'
            )
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'labels_terjual' => $produkTerjual->pluck('nama'),
            'data_terjual' => $produkTerjual->pluck('total'),

            'labels_kirim' => $produkKirim->pluck('nama'),
            'data_kirim' => $produkKirim->pluck('total'),
        ]);
    }
}
