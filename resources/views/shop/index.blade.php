<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rama Olshop</title>

<style>
body {
    background: #f5f6fa;
    font-family: Arial, sans-serif;
    margin: 0;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #f2eeee, #cb0707);
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
    font-weight: bold;
}

.navbar a:hover {
    opacity: 0.8;
}

/* HERO */
.hero {
    background: linear-gradient(90deg, #ee4d2d, #ff7337);
    color: white;
    padding: 50px 20px;
    text-align: center;
}

.countdown-box {
    margin-top: 10px;
    font-weight: bold;
}

/* ABOUT */
.about-section {
    background: white;
    padding: 60px 20px;
    margin: 40px 0;
}

.about-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
}

.about-text {
    flex: 1;
}

.about-text h2 {
    color: #ee4d2d;
}

.about-text p {
    color: #555;
    line-height: 1.8;
}

.about-image {
    flex: 1;
    text-align: center;
}

/* SEARCH */
.search-bar {
    margin: 20px auto;
    width: 60%;
    display: flex;
}

.search-bar input {
    flex: 1;
    padding: 12px;
    border-radius: 6px 0 0 6px;
    border: 1px solid #ddd;
}

.search-bar button {
    padding: 12px 20px;
    border: none;
    background: #ee4d2d;
    color: white;
    border-radius: 0 6px 6px 0;
    cursor: pointer;
}

/* CATEGORY */
.category-bar {
    text-align: center;
    margin: 20px 0;
}

.category-bar a {
    display: inline-block;
    margin: 5px;
    padding: 8px 15px;
    border-radius: 20px;
    background: #ddd;
    color: black;
    text-decoration: none;
    font-size: 14px;
}

.category-bar a.active {
    background: #ee4d2d;
    color: white;
}

/* GRID */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 25px;
    padding: 30px;
}

.product-card {
    background: white;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    position: relative;
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.image-wrapper {
    width: 100%;
    height: 250px;
    overflow: hidden;
    border-radius: 10px;
    margin-bottom: 10px;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.3s;
}

.image-wrapper:hover .product-image {
    transform: scale(1.05);
}

.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: red;
    color: white;
    padding: 5px 10px;
    font-size: 12px;
    border-radius: 5px;
}

.old-price {
    text-decoration: line-through;
    color: gray;
    font-size: 14px;
}

.price {
    color: #ee4d2d;
    font-size: 18px;
    font-weight: bold;
}

.rating {
    color: gold;
    margin: 5px 0;
}

.btn {
    display: inline-block;
    padding: 10px 15px;
    margin-top: 10px;
    background: #ee4d2d;
    color: white;
    border-radius: 6px;
    border: none;
    text-decoration: none;
    cursor: pointer;
}

.cart-count {
    background: red;
    color: white;
    font-size: 12px;
    padding: 3px 7px;
    border-radius: 50%;
    margin-left: 5px;
}

/* FOOTER */
.footer {
    background: #1f1f1f;
    color: white;
    padding: 60px 20px;
    margin-top: 80px;
}

.footer-container {
    max-width: 1100px;
    margin: auto;
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}

.footer h3 {
    margin-bottom: 10px;
}

.footer p {
    color: #bbb;
    margin: 5px 0;
}

.footer-bottom {
    text-align: center;
    margin-top: 30px;
    color: #888;
}
</style>

<script>
const endTime = new Date().getTime() + (60 * 60 * 1000);
const timer = setInterval(function() {
    const now = new Date().getTime();
    const distance = endTime - now;
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
    document.getElementById("countdown").innerHTML =
        hours + "j " + minutes + "m " + seconds + "d";
    if (distance < 0) {
        clearInterval(timer);
        document.getElementById("countdown").innerHTML = "Promo Berakhir";
    }
}, 1000);
</script>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div><strong>🛒 Rama Olshop</strong></div>
    <div>
        @auth
            <a href="{{ route('cart.view') }}">
                🛒 Keranjang
                <span class="cart-count">
                    {{ session('cart') ? count(session('cart')) : 0 }}
                </span>
            </a>

            <a href="{{ route('orders.index') }}">
                📦 My Orders
            </a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button style="background:none;border:none;color:white;font-weight:bold;cursor:pointer;">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</div>


<!-- HERO -->
<div class="hero">
    <h2>🔥 Flash Sale Hari Ini!</h2>
    <p>Diskon sampai 30% + Gratis Ongkir</p>
    <div class="countdown-box">
        Berakhir dalam: <span id="countdown"></span>
    </div>
</div>

<!-- ABOUT -->
<div class="about-section">
    <div class="about-container">
        <div class="about-text">
            <h2>Rama Olshop</h2>
            <p>
                Rama Olshop adalah toko online terpercaya yang menyediakan berbagai 
                produk snack, frozen food, dan kebutuhan harian dengan kualitas terbaik 
                dan harga terjangkau.
            </p>
            <p>
                Kami berkomitmen memberikan pelayanan cepat, pengiriman aman,
                serta produk fresh dan berkualitas untuk pelanggan setia kami.
            </p>
        </div>
        <div class="about-image">
            <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png" width="250">
        </div>
    </div>
</div>

<!-- SEARCH -->
<form method="GET" action="{{ route('shop.index') }}" class="search-bar">
    <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
    <button type="submit">🔍</button>
</form>

<!-- CATEGORY FILTER -->
<div class="category-bar">
    <a href="{{ route('shop.index') }}" 
       class="{{ request('category') ? '' : 'active' }}">Semua</a>
    <a href="?category=Snack Pedas" 
       class="{{ request('category') == 'Snack Pedas' ? 'active' : '' }}">🌶️ Snack Pedas</a>
    <a href="?category=Snack Manis" 
       class="{{ request('category') == 'Snack Manis' ? 'active' : '' }}">🍫 Snack Manis</a>
    <a href="?category=Frozen Food" 
       class="{{ request('category') == 'Frozen Food' ? 'active' : '' }}">❄️ Frozen Food</a>
    <a href="?category=Best Seller" 
       class="{{ request('category') == 'Best Seller' ? 'active' : '' }}">🔥 Best Seller</a>
</div>

<!-- PRODUK -->
<div class="product-grid">
@forelse($products as $product)
    <div class="product-card">
        <div class="badge">{{ $product->category }}</div>

        <div class="image-wrapper">
            <img 
                src="{{ $product->image 
                    ? asset('images/products/'.$product->image) 
                    : asset('images/no-image.png') }}"
                class="product-image"
            >
        </div>

        <h3>{{ $product->name }}</h3>

        <div class="rating">⭐⭐⭐⭐⭐ (4.9)</div>

        <div class="old-price">
            Rp {{ number_format($product->price + 2000, 0, ',', '.') }}
        </div>

        <div class="price">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </div>

        @auth
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn">
                    + Tambah ke Keranjang
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn">
                Login untuk beli
            </a>
        @endauth
    </div>
@empty
    <p style="text-align:center;">Produk tidak ditemukan.</p>
@endforelse
</div>

<!-- FOOTER -->
<div class="footer">
    <div class="footer-container">
        <div>
            <h3>Rama Olshop</h3>
            <p>Toko online terpercaya untuk kebutuhan snack & frozen food.</p>
        </div>

        <div>
            <h3>Contact Person</h3>
            <p>📞 0838-4203-5344</p>
            <p>📧 ramaolshop@gmail.com</p>
            <p>📍 Sumatera selatan, Palembang</p>
        </div>

        <div>
            <h3>Jam Operasional</h3>
            <p>Senin - Sabtu</p>
            <p>08.00 - 20.00 WIB</p>
        </div>
    </div>

    <div class="footer-bottom">
        © {{ date('Y') }} Rama Olshop | All Rights Reserved
    </div>
</div>

</body>
</html>
