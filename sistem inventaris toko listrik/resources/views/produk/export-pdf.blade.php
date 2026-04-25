{{-- resources/views/produk/export-pdf.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Data Produk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 100%;
            padding: 20px;
        }

        /* Header */
        .header {
            border-bottom: 3px solid #1e40af;
            margin-bottom: 20px;
            padding-bottom: 15px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title h1 {
            font-size: 24px;
            color: #1e40af;
            margin-bottom: 5px;
        }

        .header-title p {
            color: #666;
            font-size: 10px;
        }

        .header-info {
            text-align: right;
            font-size: 10px;
        }

        .header-info p {
            margin: 2px 0;
            color: #666;
        }

        /* Stats */
        .stats-section {
            margin: 20px 0;
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .stat-box {
            display: table-cell;
            border: 1px solid #ddd;
            padding: 12px;
            width: 25%;
            background: #f8f9fa;
            text-align: center;
        }

        .stat-box-title {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .stat-box-value {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
        }

        /* Table */
        .table-section {
            margin-top: 30px;
        }

        .table-title {
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background: #1e40af;
            color: white;
        }

        th {
            padding: 10px 8px;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: 1px solid #0c3ba9;
        }

        td {
            padding: 9px 8px;
            border: 1px solid #e5e7eb;
            font-size: 10px;
        }

        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        tbody tr:nth-child(odd) {
            background: white;
        }

        tbody tr:hover {
            background: #f0f4ff;
        }

        /* Column specific */
        .col-id {
            width: 12%;
            font-weight: 500;
        }

        .col-nama {
            width: 25%;
        }

        .col-deskripsi {
            width: 30%;
        }

        .col-harga {
            width: 13%;
            text-align: right;
        }

        .col-stok {
            width: 10%;
            text-align: center;
        }

        .col-tanggal {
            width: 10%;
            text-align: center;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            text-align: center;
            font-size: 9px;
            color: #999;
        }

        .footer p {
            margin: 3px 0;
        }

        /* Page break */
        @page {
            size: A4;
            margin: 15mm;
        }

        /* Badge styles */
        .badge-stok-rendah {
            background: #fee2e2;
            color: #dc2626;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: 600;
        }

        .badge-stok-normal {
            background: #dcfce7;
            color: #16a34a;
            padding: 3px 6px;
            border-radius: 3px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="header-content">
                <div class="header-title">
                    <h1>📊 Laporan Inventaris Produk</h1>
                    <p>Toko Elektronik - Manajemen Inventaris</p>
                </div>
                <div class="header-info">
                    <p><strong>Tanggal Cetak:</strong> {{ now()->format('d F Y H:i:s') }}</p>
                    <p><strong>Periode:</strong> {{ now()->format('F Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats-section">
            <div class="stat-box">
                <div class="stat-box-title">Total Produk</div>
                <div class="stat-box-value">{{ count($produks) }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-title">Total Stok</div>
                <div class="stat-box-value">{{ $produks->sum('stok') }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-title">Nilai Inventaris</div>
                <div class="stat-box-value">Rp {{ number_format($produks->sum(function($p) { return $p->harga * $p->stok; }), 0, ',', '.') }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-box-title">Stok Menipis</div>
                <div class="stat-box-value">{{ $produks->where('stok', '<=', 5)->count() }}</div>
            </div>
        </div>

        {{-- Table --}}
        <div class="table-section">
            <div class="table-title">📋 Daftar Produk</div>
            <table>
                <thead>
                    <tr>
                        <th class="col-id">ID Produk</th>
                        <th class="col-nama">Nama Produk</th>
                        <th class="col-deskripsi">Deskripsi</th>
                        <th class="col-harga">Harga</th>
                        <th class="col-stok">Stok</th>
                        <th class="col-tanggal">Tanggal Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produks as $p)
                        <tr>
                            <td class="col-id">{{ $p->id_produk }}</td>
                            <td class="col-nama"><strong>{{ $p->nama_produk }}</strong></td>
                            <td class="col-deskripsi">{{ $p->deskripsi_produk ?? '-' }}</td>
                            <td class="col-harga">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td class="col-stok">
                                <span class="{{ $p->stok <= 5 ? 'badge-stok-rendah' : 'badge-stok-normal' }}">
                                    {{ $p->stok }}
                                </span>
                            </td>
                            <td class="col-tanggal">{{ $p->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px; color: #999;">
                                Tidak ada data produk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p>Laporan ini digenerate secara otomatis oleh Sistem Manajemen Inventaris</p>
            <p>&copy; {{ date('Y') }} Toko Elektronik. Semua hak dilindungi.</p>
        </div>
    </div>
</body>
</html>
