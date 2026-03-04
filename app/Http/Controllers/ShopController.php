<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ShopController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN TOKO (FILTER + SEARCH)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('name')->get();

        return view('shop.index', compact('products'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH KE KERANJANG
    |--------------------------------------------------------------------------
    */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = [
                'id'    => $product->id,
                'name'  => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'qty'   => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()
            ->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    /*
    |--------------------------------------------------------------------------
    | LIHAT KERANJANG
    |--------------------------------------------------------------------------
    */
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('shop.cart', compact('cart'));
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS DARI KERANJANG
    |--------------------------------------------------------------------------
    */
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()
            ->route('cart.view')
            ->with('success', 'Produk dihapus dari keranjang');
    }

    public function delete($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong');
        }

        DB::beginTransaction();

        try {

            $order = Order::create([
            'user_id'          => auth()->id(), // 🔥 INI WAJIB
            'order_number'     => 'INV-' . date('Ymd') . '-' . rand(1000, 9999),
            'customer_name'    => $request->customer_name,
            'customer_address' => $request->customer_address,
            'customer_phone'   => $request->customer_phone,
            'payment_method'   => $request->payment_method,
            'total_price'      => 0,
            'status'           => 'menunggu_pembayaran',
            'order_date'       => now()
        ]);

            $total = 0;

            foreach ($cart as $item) {

                $product = Product::lockForUpdate()->findOrFail($item['id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception('Stok ' . $product->name . ' tidak mencukupi');
                }

                $subtotal = $product->price * $item['qty'];

                OrderDetail::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'qty'        => $item['qty'],
                    'price'      => $product->price,
                    'subtotal'   => $subtotal
                ]);

                $product->stock -= $item['qty'];
                $product->save();

                $total += $subtotal;
            }

            $order->update(['total_price' => $total]);

            session()->forget('cart');

            DB::commit();

            return redirect()->route('struk', $order->id);

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN STRUK
    |--------------------------------------------------------------------------
    */
    public function struk($id)
    {
        $order = Order::with('details.product')->findOrFail($id);
        return view('shop.struk', compact('order'));
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD PDF STRUK
    |--------------------------------------------------------------------------
    */
    public function downloadStruk($id)
    {
        $order = Order::with('details.product')->findOrFail($id);

        $pdf = Pdf::loadView('shop.struk_pdf', compact('order'));

        return $pdf->download('Struk-' . $order->order_number . '.pdf');
    }
}
