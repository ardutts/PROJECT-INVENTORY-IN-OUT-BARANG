<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('show_deleted') && Auth::user()->role->name === 'Admin') {
            $query = Product::onlyTrashed();
        } else {
            $query = Product::query();
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->has('status')) {
            $column = (Auth::user()->role->name === 'Admin' || Auth::user()->role->name === 'Seller') ? 'stock' : 'display_stock';
            if ($request->status === 'tersedia') {
                $query->where($column, '>', 0);
            } elseif ($request->status === 'habis') {
                $query->where($column, '<=', 0);
            }
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        if ($request->expectsJson()) {
            return response()->json($products);
        }

        return view('inventaris', compact('products'));
    }

   public function sellerDashboard()
{
    $totalTerjual = Transaction::where('user_id', Auth::id())
        ->where('type', 'sale')
        ->sum('quantity');

    $logs = Transaction::with('product')
        ->where('user_id', Auth::id())
        ->where('type', 'sale')
        ->latest()
        ->take(5)
        ->get();
        
    $totalStokGudang = Product::sum('stock');
    $totalStokEtalase = Product::sum('display_stock');

    return view('seller_dashboard', compact(
        'totalTerjual', 
        'logs', 
        'totalStokGudang', 
        'totalStokEtalase'
    ));
}

    public function customerHistory()
    {
        $history = Transaction::with('product')
            ->where('user_id', Auth::id())
            ->where('type', 'buy')
            ->latest()
            ->paginate(10);

        return view('customer_history', compact('history'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product = Product::withTrashed()->where('name', $data['name'])->first();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $message = "";
        DB::transaction(function () use ($data, &$product, &$message) {
            if ($product) {
                if ($product->trashed()) $product->restore();
                $product->stock += $data['stock'];
                $product->price = $data['price'];
                if (isset($data['image'])) {
                    if ($product->image) Storage::disk('public')->delete($product->image);
                    $product->image = $data['image'];
                }
                $product->save();
                $message = "Stok gudang diperbarui.";
            } else {
                $product = Product::create($data);
                $message = "Produk baru ditambahkan.";
            }

            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $data['stock'],
                'price_at_transaction' => $data['price'],
                'type' => 'purchase'
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'product' => $product], 201);
        }

        return redirect()->route('inventaris')->with('success', $message);
    }

    public function sell(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);

        if ($quantity > $product->stock) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Stok gudang tidak cukup!'], 400);
            }
            return redirect()->back()->with('error', "Stok gudang tidak cukup!");
        }

        DB::transaction(function () use ($product, $quantity) {
            $product->decrement('stock', $quantity);
            $product->increment('display_stock', $quantity);

            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_at_transaction' => $product->price,
                'type' => 'sale'
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Berhasil memajang barang.']);
        }

        return redirect()->back()->with('success', "Berhasil memajang barang.");
    }

    public function returnProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);

        if ($quantity > $product->display_stock) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Stok etalase tidak cukup!'], 400);
            }
            return redirect()->back()->with('error', "Stok etalase tidak cukup!");
        }

        DB::transaction(function () use ($product, $quantity) {
            $product->decrement('display_stock', $quantity);
            $product->increment('stock', $quantity);

            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_at_transaction' => $product->price,
                'type' => 'return'
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Berhasil mengembalikan barang ke gudang.']);
        }

        return redirect()->back()->with('success', "Berhasil mengembalikan barang ke gudang.");
    }

    public function buy(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);

        if ($quantity > $product->display_stock) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Stok etalase habis!'], 400);
            }
            return redirect()->back()->with('error', "Stok etalase habis!");
        }

        DB::transaction(function () use ($product, $quantity) {
            $product->decrement('display_stock', $quantity);

            Transaction::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price_at_transaction' => $product->price,
                'type' => 'buy'
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Pembelian sukses!']);
        }

        return redirect()->back()->with('success', "Pembelian sukses!");
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Produk berhasil diarsipkan.']);
        }

        return redirect()->back()->with('success', 'Produk berhasil diarsipkan.');
    }

    public function restore($id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        $product->restore();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Produk berhasil dikembalikan.']);
        }

        return redirect()->back()->with('success', 'Produk berhasil dikembalikan.');
    }
}