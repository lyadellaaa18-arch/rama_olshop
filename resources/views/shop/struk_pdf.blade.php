<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 10px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 26px;
            font-weight: bold;
            color: #ff6b00;
        }

        .invoice-label {
            background: #ff6b00;
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 13px;
        }

        .section {
            margin-top: 30px;
        }

        .info {
            width: 100%;
            margin-top: 20px;
        }

        .info td {
            vertical-align: top;
            padding: 5px 0;
            font-size: 14px;
        }

        table.products {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        table.products th {
            background: #f2f2f2;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }

        table.products td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .total-box {
            margin-top: 20px;
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #ff6b00;
        }

        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }

        .divider {
            height: 2px;
            background: #ff6b00;
            margin-top: 15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <div class="brand">RAMA OLSHOP</div>
        <div class="invoice-label">INVOICE</div>
    </div>

    <div class="divider"></div>

    <table class="info">
        <tr>
            <td width="50%">
                <strong>Billing To:</strong><br>
                {{ $order->customer_name }}<br>
                {{ $order->customer_phone }}<br>
                {{ $order->customer_address }}
            </td>
            <td width="50%" align="right">
                <strong>No Invoice:</strong> {{ $order->order_number }}<br>
                <strong>Tanggal:</strong> {{ $order->order_date }}<br>
                <strong>Metode:</strong> {{ $order->payment_method }}
            </td>
        </tr>
    </table>

    <table class="products">
        <thead>
            <tr>
                <th>Produk</th>
                <th width="80">Qty</th>
                <th width="120">Harga</th>
                <th width="120">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        TOTAL: Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </div>

    <div class="footer">
        Terima kasih telah berbelanja di Rama Olshop 🧡
    </div>

</div>

</body>
</html>
