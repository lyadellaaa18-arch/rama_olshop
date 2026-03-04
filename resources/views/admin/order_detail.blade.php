<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Order - Rama Olshop</title>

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

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .card h3 {
            margin-top: 0;
            color: #198754;
        }

        .info p {
            margin: 8px 0;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #198754;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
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

        /* BUTTON */
        .btn {
            padding: 9px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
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
            text-decoration: none;
        }

        .btn-gray:hover {
            background: #5c636a;
        }

        .footer-link {
            display: inline-block;
            margin-top: 15px;
        }

        select {
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .total {
            text-align: right;
            margin-top: 15px;
            color: #198754;
        }
    </style>
</head>
<body>

<div class="header">
    📦 Detail Order - Rama Olshop
</div>

<div class="container">

    @if(session('success'))
        <div class="card" style="background:#d1e7dd; color:#0f5132;">
            {{ session('success') }}
        </div>
    @endif

    <!-- INFO ORDER -->
    <div class="card">
        <h3>Informasi Pembeli</h3>
        <div class="info">
            <p><strong>No Order:</strong> {{ $order->order_number }}</p>
            <p><strong>Nama:</strong> {{ $order->user->name ?? $order->customer_name }}</p>
            <p><strong>Alamat:</strong> {{ $order->customer_address }}</p>
            <p><strong>HP:</strong> {{ $order->customer_phone }}</p>
            <p>
                <strong>Status:</strong>
                @if($order->status == 'Selesai')
                    <span class="badge success">Selesai</span>
                @else
                    <span class="badge pending">{{ $order->status }}</span>
                @endif
            </p>
        </div>
    </div>

    <!-- PRODUK -->
    <div class="card">
        <h3>Daftar Produk</h3>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->details as $detail)
                <tr>
                    <td>{{ $detail->product->name ?? '-' }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($detail->price,0,',','.') }}</td>
                    <td>Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3 class="total">
            Total: Rp {{ number_format($order->total_price,0,',','.') }}
        </h3>
    </div>

    <!-- UPDATE STATUS -->
    <div class="card">
        <h3>Update Status</h3>

        <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST">
            @csrf

            <select name="status">
                <option {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                <option {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="btn btn-green">
                Update
            </button>
        </form>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-gray footer-link">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

</body>
</html>
