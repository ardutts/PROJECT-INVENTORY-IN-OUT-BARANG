<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $jumlahBarang = Product::count();

        $jumlahBarangMasuk = Transaction::where('type', 'purchase')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('quantity');

        $jumlahBarangDijual = Transaction::where('type', 'sale')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('quantity');

        $nominalDijual = Transaction::where('type', 'sale')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->select(DB::raw('SUM(quantity * price_at_transaction) as total'))
            ->first()->total ?? 0;

        $jumlahBarangDibeli = Transaction::where('type', 'buy')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('quantity');

        $nominalDibeli = Transaction::where('type', 'buy')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->select(DB::raw('SUM(quantity * price_at_transaction) as total'))
            ->first()->total ?? 0;

        $jumlahBarangRetur = Transaction::where('type', 'return')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('quantity');

        $query = Transaction::with(['user', 'product', 'user.role']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('product', function($pq) use ($search) {
                    $pq->where('name', 'LIKE', "%$search%");
                })->orWhereHas('user', function($uq) use ($search) {
                    $uq->where('name', 'LIKE', "%$search%");
                });
            });
        }

        $riwayat = $query->latest()->paginate(20);

        return view('laporan', compact(
            'jumlahBarang',
            'jumlahBarangMasuk',
            'jumlahBarangDijual',
            'nominalDijual',
            'jumlahBarangDibeli',
            'nominalDibeli',
            'jumlahBarangRetur',
            'riwayat'
        ));
    }

    public function cetak(Request $request)
    {
        $type = $request->query('type', 'stok');
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        if ($type === 'stok') {
            $data = Product::all();
            $title = "Laporan Stok Barang Seluruhnya";
            return view('laporan_cetak_stok', compact('data', 'title'));
        }

        $query = Transaction::with(['product', 'user'])
                    ->whereBetween('created_at', [$startOfMonth, $endOfMonth])->whereHas('product');

        if ($type === 'masuk') {
            $data = $query->where('type', 'purchase')->get();
            $title = "Laporan Barang Masuk (Restock)";
        } elseif ($type === 'keluar') {
            $data = $query->where('type', 'sale')->get();
            $title = "Laporan Distribusi ke Etalase";
        } elseif ($type === 'terjual') {
            $data = $query->where('type', 'buy')->get();
            $title = "Laporan Penjualan (Customer)";
        } elseif ($type === 'Retur' || $type === 'retur') {
            $data = $query->where('type', 'return')->get();
            $title = "Barang Retur ke Gudang";
        }

        return view('laporan_cetak_transaksi', compact('data', 'title', 'type'));
    }
}