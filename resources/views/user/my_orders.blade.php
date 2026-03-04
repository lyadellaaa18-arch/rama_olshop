<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg,#fff6ed,#ffe9d6); font-family: 'Segoe UI', sans-serif;">

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0" style="color:#ea580c;">
            📦 Riwayat Pesanan Saya
        </h2>

        <a href="{{ route('shop.index') }}"
           class="btn rounded-pill px-4"
           style="border:2px solid #ea580c; color:#ea580c;">
            ← Kembali Belanja
        </a>
    </div>

    <!-- CARD -->
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4">

            @if($orders->count() > 0)

            <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead style="background: linear-gradient(90deg,#ea580c,#fb923c); color:white;">
                        <tr>
                            <th>No</th>
                            <th>No Order</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $key => $order)
                        <tr style="transition:0.2s;"
                            onmouseover="this.style.background='#fff1e6'"
                            onmouseout="this.style.background='white'">

                            <td class="fw-semibold">
                                {{ $key + 1 }}
                            </td>

                            <td class="fw-bold" style="color:#c2410c;">
                                {{ $order->order_number }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
                            </td>

                            <td>
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#fed7aa; color:#9a3412;">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td class="fw-bold" style="color:#ea580c;">
                                Rp {{ number_format($order->total_price,0,',','.') }}
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="btn btn-sm rounded-pill px-3"
                                       style="border:1px solid #ea580c; color:#ea580c;">
                                        Detail
                                    </a>

                                    <a href="{{ route('struk', $order->id) }}"
                                       class="btn btn-sm rounded-pill px-3"
                                       style="background:#ea580c; color:white;">
                                        Struk
                                    </a>

                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @else

            <div class="text-center py-5">
                <h5 style="color:#c2410c;">Belum ada pesanan 😅</h5>

                <a href="{{ route('shop.index') }}"
                   class="btn rounded-pill mt-3 px-4"
                   style="background:#ea580c; color:white;">
                    Mulai Belanja
                </a>
            </div>

            @endif

        </div>
    </div>

</div>

</body>
</html>
