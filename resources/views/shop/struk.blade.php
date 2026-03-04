<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembelian</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
}

.container{
    width:800px;
    position:relative;
    margin:40px auto;
    background:white;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    overflow:hidden;
}

.header{
    background:linear-gradient(135deg,#ff7a00,#ff4d00);
    color:white;
    padding:30px;
    position:relative;
}

.header h1{
    margin:0;
    font-size:26px;
}

.status{
    position:absolute;
    right:30px;
    top:35px;
    background:rgba(255,255,255,0.25);
    padding:8px 16px;
    border-radius:20px;
    font-size:13px;
}

.content{
    padding:30px;
}

.info{
    display:flex;
    justify-content:space-between;
    margin-bottom:25px;
    font-size:14px;
}

.customer{
    background:#fff5ec;
    border-left:4px solid #ff7a00;
    padding:15px 20px;
    border-radius:10px;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:20px;
}

thead{
    background:#fff1e6;
}

th{
    padding:12px;
    text-align:left;
    color:#ff6a00;
    font-size:14px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
    font-size:14px;
}

.total{
    text-align:right;
    margin-top:10px;
}

.total h2{
    margin:5px 0 0 0;
    color:#ff4d00;
}

.btn{
    display:inline-block;
    background:#ff6a00;
    color:white;
    padding:12px 30px;
    border-radius:25px;
    text-decoration:none;
    font-size:14px;
    margin-top:20px;
}

.btn-outline{
    background:white;
    color:#ff6a00;
    border:2px solid #ff6a00;
}

.btn:hover{
    opacity:0.9;
}
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>RAMA OLSHOP</h1>
        <small>Invoice Pembelian</small>

        <div class="status">
            {{ ucfirst($order->status) }}
        </div>
    </div>

    <div class="content">

        <div class="info">
            <div>
                <strong>No:</strong> {{ $order->order_number }} <br>
                <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y H:i') }}
            </div>

            <div>
                <strong>Pembayaran:</strong> {{ $order->payment_method }}
            </div>
        </div>

        <div class="customer">
            <strong>{{ $order->customer_name }}</strong><br>
            {{ $order->customer_address }}<br>
            {{ $order->customer_phone }}
        </div>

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
                    <td>{{ $detail->product->name }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($detail->price,0,',','.') }}</td>
                    <td>Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            <small>TOTAL PEMBAYARAN</small>
            <h2>Rp {{ number_format($order->total_price,0,',','.') }}</h2>
        </div>

        <div style="text-align:center;">
            <a href="{{ route('struk.download',$order->id) }}" class="btn">
                Download PDF
            </a>
        </div>

    </div>
</div>

<!-- ✅ TOMBOL DI LUAR STRUK -->
<div style="text-align:center; margin-bottom:40px;">
    <a href="{{ route('shop.index') }}" class="btn btn-outline">
        ← Kembali ke Shop
    </a>
</div>

</body>
</html>
