<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Rama Olshop</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #198754, #157347);
            color: white;
            padding: 22px 40px;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .container {
            padding: 30px 40px;
        }

        /* BUTTON */
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .btn-green {
            background: #198754;
            color: white;
        }

        .btn-green:hover {
            background: #157347;
        }

        .btn-gray {
            background: #6c757d;
            color: white;
        }

        .btn-gray:hover {
            background: #5c636a;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #bb2d3b;
        }

        /* STATS */
        .stats {
            display: flex;
            gap: 20px;
            margin: 30px 0;
        }

        .card {
            flex: 1;
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h2 {
            color: #198754;
            margin: 0;
            font-size: 26px;
        }

        .card p {
            margin-top: 8px;
            color: #666;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        th {
            background: #198754;
            color: white;
            padding: 14px;
            font-size: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
            font-size: 14px;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* BADGE */
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .action-group {
            display: flex;
            gap: 8px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="header">
    ⚙ Dashboard Admin - Rama Olshop
</div>

<div class="container">

    <div style="margin-bottom:20px;">
    <a href="{{ route('admin.products') }}" class="btn btn-green">
        📦 Kelola Produk
    </a>

    <a href="{{ route('admin.laporan') }}" class="btn btn-green">
        📊 Laporan Pendapatan
    </a>

    <a href="{{ route('shop.index') }}" class="btn btn-gray">
        🛒 Kembali ke Shop
    </a>
</div>

    <!-- STATISTIK -->
    <div class="stats">
        <div class="card">
            <h2>{{ $totalTransaksi }}</h2>
            <p>Total Transaksi</p>
        </div>

        <div class="card">
            <h2>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            <p>Total Pendapatan</p>
        </div>
    </div>

    <!-- TABEL ORDER -->
    <table>
        <thead>
            <tr>
                <th>No Transaksi</th>
                <th>Pembeli</th>
                <th>Total</th>
                <th>Status</th>
                <th style="width:200px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>

                <td>
                    {{ $order->user->name ?? $order->customer_name ?? '-' }}
                </td>

                <td>
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </td>

                <td>
                    @if($order->status == 'Selesai')
                        <span class="badge success">Selesai</span>
                    @else
                        <span class="badge pending">
                            {{ $order->status }}
                        </span>
                    @endif
                </td>

                <td>
                    <div class="action-group">

                        <!-- DETAIL -->
                        <a href="{{ route('admin.order.show', $order->id) }}" 
                           class="btn btn-green">
                            Detail
                        </a>

                        <!-- HAPUS -->
                        <form action="{{ route('admin.order.delete', $order->id) }}" 
                              method="POST"
                              onsubmit="return confirm('Yakin mau hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Hapus
                            </button>
                        </form>

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="empty">
                    Belum ada transaksi
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
