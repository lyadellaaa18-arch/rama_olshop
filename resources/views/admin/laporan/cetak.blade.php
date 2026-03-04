<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pendapatan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #777;
        }

        hr {
            border: 0;
            border-top: 2px solid #444;
            margin: 10px 0 20px 0;
        }

        .info {
            margin-bottom: 15px;
        }

        .info span {
            display: inline-block;
            margin-right: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }

        td {
            padding: 7px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .status {
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 10px;
            color: white;
        }

        .selesai {
            background: #27ae60;
        }

        .menunggu {
            background: #f39c12;
        }

        .total-box {
            margin-top: 20px;
            text-align: right;
            font-size: 14px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            text-align: right;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN PENDAPATAN</h2>
        <p>Rama Olshop</p>
        <p>Dicetak pada: {{ date('d-m-Y') }}</p>
    </div>

    <hr>

    <div class="info">
        <span><strong>Tahun:</strong> {{ $tahun ?? 'Semua' }}</span>
        <span><strong>Bulan:</strong>
            @if($bulan)
                {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
            @else
                Semua Bulan
            @endif
        </span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Tanggal</th>
                <th width="30%">No Order</th>
                <th width="20%">Status</th>
                <th width="25%">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $key => $order)
            <tr>
                <td align="center">{{ $key + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}</td>
                <td>{{ $order->order_number }}</td>
                <td align="center">
                    @if($order->status == 'Selesai')
                        <span class="status selesai">SELESAI</span>
                    @else
                        <span class="status menunggu">{{ strtoupper($order->status) }}</span>
                    @endif
                </td>
                <td class="text-right">
                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" align="center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Pendapatan: Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <div class="footer">
        Tanda tangan Admin
        <br><br><br>
        _______________________
    </div>

</body>
</html>
