<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 🔹 Tampilkan riwayat pesanan user yang sedang login
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('user.my_orders', compact('orders'));
    }

    // 🔹 Detail pesanan user
    public function show($id)
    {
        $order = Order::where('id', $id)
                      ->where('user_id', Auth::id())
                      ->firstOrFail();

        return view('user.order_detail', compact('order'));
    }
}
