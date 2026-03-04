<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f5f6fa;
        }

        .navbar {
            background: linear-gradient(90deg, #ee4d2d, #ff7337);
            padding: 20px 40px;
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .container {
            width: 85%;
            margin: 30px auto;
        }

        .cart-wrapper {
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .cart-items {
            flex: 2;
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        }

        .summary {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
            position: sticky;
            top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #eee;
            font-size: 13px;
            color: #777;
        }

        td {
            padding: 18px 12px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: middle;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .product-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #eee;
        }

        .product-name {
            font-weight: 600;
            color: #333;
        }

        .price {
            color: #ee4d2d;
            font-weight: bold;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: none;
            background: #ee4d2d;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .btn-danger {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            background: #ff4d4f;
            color: white;
        }

        .checkout-btn {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            border-radius: 8px;
            border: none;
            background: #ee4d2d;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
        }

        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .total-price {
            font-size: 22px;
            font-weight: bold;
            color: #ee4d2d;
            margin: 10px 0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 9px;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-top: 5px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        .alert {
            background: #ffe5e5;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            color: #c0392b;
        }
    </style>
</head>
<body>

<div class="navbar">
    🛒 Keranjang Belanja
</div>

<div class="container">
    <div class="cart-wrapper">

        {{-- LIST PRODUK --}}
        <div class="cart-items">

            @php
                $cart = $cart ?? [];
            @endphp

            <table>
                <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($cart as $id => $item)
                    <tr>
                        <td>
                            <div class="product-info">
                                <img class="product-img"
                                     src="{{ asset('images/products/' . ($item['image'] ?? 'no-image.png')) }}"
                                     alt="product">

                                <div class="product-name">
                                    {{ $item['name'] }}
                                </div>
                            </div>
                        </td>

                        <td class="price">
                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                        </td>

                        <td>
                            <div class="qty-control">
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="qty-btn">−</button>
                                </form>

                                <span>{{ $item['qty'] }}</span>

                                <form action="{{ route('cart.add', $id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="qty-btn">+</button>
                                </form>
                            </div>
                        </td>

                        <td class="price">
                            Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                        </td>

                        <td>
                            <form action="{{ route('cart.delete', $id) }}" method="POST">
                                @csrf
                                <button class="btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Keranjang masih kosong 🛒
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- SUMMARY --}}
        <div class="summary">

            @php
                $total = collect($cart)->sum(function($item){
                    return $item['price'] * $item['qty'];
                });
            @endphp

            <h3>Total Belanja</h3>
            <p class="total-price">
                Rp {{ number_format($total, 0, ',', '.') }}
            </p>

            <hr>

            <form action="{{ route('checkout') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Pembeli</label>
                    <input type="text" name="customer_name" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="customer_address" required></textarea>
                </div>

                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="customer_phone" required>
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="payment_method" required>
                        <option value="COD">COD</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>

                <button class="checkout-btn"
                        {{ empty($cart) ? 'disabled' : '' }}>
                    Checkout Sekarang
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
