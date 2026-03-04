<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function cetak(Request $request)
    {
        $tahun = $request->tahun;
        $bulan = $request->bulan;

        $query = Order::query();

        // Filter berdasarkan tahun
        if ($tahun) {
            $query->whereYear('order_date', $tahun);
        }

        // Filter berdasarkan bulan
        if ($bulan) {
            $query->whereMonth('order_date', $bulan);
        }

        $orders = $query->get();

        // Hitung total keseluruhan
        $total = $orders->sum('total_price');

        $pdf = Pdf::loadView('admin.laporan.cetak', [
            'orders' => $orders,
            'total' => $total,
            'tahun' => $tahun,
            'bulan' => $bulan
        ]);

        return $pdf->download('laporan-' . ($bulan ?? 'semua') . '-' . ($tahun ?? 'semua') . '.pdf');
    }
}
