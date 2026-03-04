<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff4e6;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-custom {
            border-radius: 18px;
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            background: #ffffff;
        }

        .btn-orange {
            background: #ff7a00;
            color: white;
            border-radius: 30px;
            padding: 8px 22px;
            border: none;
            font-weight: 500;
        }

        .btn-orange:hover {
            background: #e66d00;
            color: white;
        }

        .badge-orange {
            background: #ff9800;
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        .table thead {
            background: #fff3e6;
        }

        .total-highlight {
            font-size: 20px;
            font-weight: 600;
            color: #ff7a00;
        }

        h3 {
            font-weight: 600;
            color: #d35400;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>📦 Detail Pesanan</h3>
        <a href="{{ route('orders.index') }}" class="btn btn-orange">
            ← Kembali
        </a>
    </div>

    <!-- Informasi Order -->
    <div class="card card-custom p-4 mb-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>No Order:</strong> {{ $order->order_number }}
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Tanggal:</strong> 
                {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Status:</strong> 
                <span class="badge-orange">
                    {{ ucfirst(str_replace('_',' ',$order->status)) }}
                </span>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Metode Pembayaran:</strong> {{ $order->payment_method }}
            </div>
        </div>

        <div class="text-end total-highlight">
            Total: Rp {{ number_format($order->total_price,0,',','.') }}
        </div>
    </div>

    <!-- Daftar Produk -->
    <div class="card card-custom p-4">
        <h5 class="mb-3">🛒 Daftar Produk</h5>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($order->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name ?? '-' }}</td>
                        <td>Rp {{ number_format($detail->price,0,',','.') }}</td>
                        <td>{{ $detail->qty }}</td>
                        <td class="text-end">
                            Rp {{ number_format($detail->subtotal,0,',','.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Tidak ada produk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
