<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>📦 Detail Pesanan</h3>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p><strong>No Order:</strong> {{ $order->order_number }}</p>
            <p><strong>Tanggal:</strong> 
                {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
            </p>
            <p><strong>Status:</strong> 
                <span class="badge bg-warning text-dark">
                    {{ $order->status }}
                </span>
            </p>
            <p><strong>Total:</strong> 
                Rp {{ number_format($order->total_price,0,',','.') }}
            </p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Daftar Produk
        </div>
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td>Rp {{ number_format($detail->price,0,',','.') }}</td>
                        <td>{{ $detail->qty }}</td>
                        <td>Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
