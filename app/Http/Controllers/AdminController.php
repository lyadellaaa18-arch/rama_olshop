<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $orders = Order::with('user')->latest()->get();

        $totalTransaksi = $orders->count();
        $totalPendapatan = $orders->where('status', 'Selesai')->sum('total_price');

        return view('admin.dashboard', compact(
            'orders',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN KEUANGAN BULANAN
    |--------------------------------------------------------------------------
    */public function laporanBulanan(Request $request)
{
    // Ambil tahun dari dropdown, kalau kosong pakai tahun sekarang
    $tahun = $request->get('tahun', date('Y'));

    $laporan = Order::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(id) as total_transaksi'),
            DB::raw('SUM(total_price) as total_pendapatan')
        )
        ->whereYear('created_at', $tahun)
        ->where('status', 'Selesai')
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->orderBy('bulan')
        ->get();

    return view('admin.laporan', compact('laporan', 'tahun'));
}

    /*
    |--------------------------------------------------------------------------
    | DETAIL ORDER
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $order = Order::with('details.product')->findOrFail($id);
        return view('admin.order_detail', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS ORDER
    |--------------------------------------------------------------------------
    */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required'
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()
            ->with('success', 'Status order berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS ORDER / TRANSAKSI
    |--------------------------------------------------------------------------
    */
    public function deleteOrder($id)
    {
        $order = Order::findOrFail($id);

        if ($order->details()) {
            $order->details()->delete();
        }

        $order->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN KELOLA PRODUK
    |--------------------------------------------------------------------------
    */
    public function products()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH PRODUK
    |--------------------------------------------------------------------------
    */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/products'), $imageName);
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
            'image' => $imageName
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PRODUK
    |--------------------------------------------------------------------------
    */
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category = $request->category;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/products'), $imageName);
            $product->image = $imageName;
        }

        $product->save();

        return redirect()->back()->with('success', 'Produk berhasil diupdate');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS PRODUK
    |--------------------------------------------------------------------------
    */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(public_path('images/products/' . $product->image))) {
            unlink(public_path('images/products/' . $product->image));
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }
}
