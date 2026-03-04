<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan</title>

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f4f6f9, #e9f5ee);
    }

    .header {
        background: linear-gradient(135deg, #198754, #157347);
        color: white;
        padding: 25px 40px;
        font-size: 24px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .container {
        padding: 40px;
    }

    .dropdown-area {
        margin-bottom: 20px;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        display: inline-block;
    }

    .dropdown-area select {
        padding: 8px 12px;
        font-size: 14px;
        border-radius: 8px;
        border: 1px solid #ddd;
        margin-right: 15px;
        transition: 0.3s;
    }

    .btn-cetak {
        background: #198754;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-cetak:hover {
        background: #157347;
    }

    .report-box {
        background: white;
        padding: 40px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .report-title {
        font-size: 22px;
        margin-bottom: 20px;
        font-weight: 600;
        color: #198754;
        border-left: 5px solid #198754;
        padding-left: 15px;
    }

    .report-row {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .report-item {
        flex: 1;
        min-width: 250px;
        background: linear-gradient(135deg, #f8f9fa, #ffffff);
        padding: 35px;
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .report-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }

    .report-item h2 {
        margin: 0;
        color: #198754;
        font-size: 32px;
        font-weight: bold;
    }

    .report-item p {
        margin-top: 10px;
        font-size: 15px;
        color: #6c757d;
    }
</style>
</head>

<body>

<div class="header">
    Laporan Keuangan Tahun {{ $tahun }}
</div>

<div class="container">

    <!-- DROPDOWN + CETAK -->
    <div class="dropdown-area">
        <form method="GET" action="{{ url()->current() }}">

            <label><strong>Pilih Tahun:</strong></label>
            <select name="tahun" onchange="this.form.submit()">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}"
                        {{ request('tahun', $tahun) == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>

            <label><strong>Pilih Bulan:</strong></label>
            <select name="bulan" onchange="this.form.submit()">
                <option value="">-- Semua Bulan --</option>

                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}"
                        {{ request('bulan') == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                    </option>
                @endfor
            </select>

        </form>

        <!-- TOMBOL CETAK -->
        <br><br>
       <a href="{{ route('admin.laporan.cetak', [
        'tahun' => request('tahun', $tahun),
        'bulan' => request('bulan')
    ]) }}" class="btn-cetak">
        🖨 Cetak PDF
    </a>

    </div> 

    <div class="report-box">

        @if(request('bulan'))

            @php
                $data = $laporan->firstWhere('bulan', request('bulan'));
            @endphp

            @if($data)

                <div class="report-title">
                    Laporan Bulan {{ \Carbon\Carbon::create()->month($data->bulan)->format('F') }}
                </div>

                <div class="report-row">
                    <div class="report-item">
                        <h2>{{ $data->total_transaksi }}</h2>
                        <p>Total Transaksi</p>
                    </div>

                    <div class="report-item">
                        <h2>Rp {{ number_format($data->total_pendapatan, 0, ',', '.') }}</h2>
                        <p>Total Pendapatan</p>
                    </div>
                </div>

            @else
                <p>Tidak ada transaksi di bulan ini.</p>
            @endif

        @else

            <div class="report-title">
                Ringkasan Tahun {{ $tahun }}
            </div>

            <div class="report-row">
                <div class="report-item">
                    <h2>{{ $laporan->sum('total_transaksi') }}</h2>
                    <p>Total Transaksi Tahun Ini</p>
                </div>

                <div class="report-item">
                    <h2>Rp {{ number_format($laporan->sum('total_pendapatan'), 0, ',', '.') }}</h2>
                    <p>Total Pendapatan Tahun Ini</p>
                </div>
            </div>

        @endif

    </div>

</div>

</body>
</html>
