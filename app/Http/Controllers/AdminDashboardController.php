<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $startOfWeek = Carbon::now()->startOfWeek(); 
        $endOfWeek = Carbon::now()->endOfWeek();     

        $barangTerjualMingguIni = Transaction::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->where('type', 'buy')->sum('quantity');
            
        $barangMasukMingguIni = Transaction::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->where('type', 'purchase')->sum('quantity');

        $topProducts = Transaction::where('type', 'buy')
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        $sellerActivity = Transaction::where('type', 'sale')
            ->with(['user', 'product'])
            ->latest()
            ->take(10)
            ->get();

        $transaksiMingguan = Transaction::whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->with(['user', 'product', 'user.role'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'barangTerjualMingguIni',
            'barangMasukMingguIni',
            'topProducts',
            'sellerActivity',
            'transaksiMingguan'
        ));
    }
}