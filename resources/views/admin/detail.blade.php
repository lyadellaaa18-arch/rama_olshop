<h2>Detail Pesanan</h2>

<p>
<b>No Transaksi:</b> {{ $order->order_number }} <br>
<b>Pembeli:</b> {{ $order->customer_name }} <br>
<b>Alamat:</b> {{ $order->customer_address }} <br>
<b>No HP:</b> {{ $order->customer_phone }} <br>
<b>Pembayaran:</b> {{ $order->payment_method }} <br>
<b>Status:</b> {{ ucwords(str_replace('_',' ',$order->status)) }}
</p>

<hr>

<table border="1" cellpadding="10">
<tr>
    <th>Produk</th>
    <th>Qty</th>
    <th>Harga</th>
    <th>Subtotal</th>
</tr>

@foreach($order->details as $item)
<tr>
    <td>{{ $item->product->name }}</td>
    <td>{{ $item->qty }}</td>
    <td>Rp {{ number_format($item->price,0,',','.') }}</td>
    <td>Rp {{ number_format($item->subtotal,0,',','.') }}</td>
</tr>
@endforeach
</table>

<hr>

<form action="/admin/status/{{ $order->id }}" method="POST">
    @csrf
    <label>Ubah Status:</label>
    <select name="status">
        <option value="menunggu_pembayaran">Menunggu Pembayaran</option>
        <option value="diproses">Diproses</option>
        <option value="selesai">Selesai</option>
    </select>
    <button type="submit">Update</button>
</form>
