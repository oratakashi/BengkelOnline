<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota - {{ $transaksi->no_antrian }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            font-size: 14px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
        }
        .info-section {
            margin-bottom: 30px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
        }
        .info-value {
            flex: 1;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-menunggu {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-proses {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-dibatalkan {
            background-color: #fee2e2;
            color: #991b1b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f3f4f6;
            padding: 12px;
            text-align: left;
            border-bottom: 2px solid #333;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #333;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 18px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BENGKEL ONLINE</h1>
        <p>Jl. Contoh No. 123, Kota Contoh</p>
        <p>Telp: (021) 12345678</p>
    </div>

    <div class="info-section">
        <h2 style="margin-bottom: 15px;">Nota Antrian</h2>
        <div class="info-row">
            <div class="info-label">No. Antrian:</div>
            <div class="info-value"><strong>{{ $transaksi->no_antrian }}</strong></div>
        </div>
        <div class="info-row">
            <div class="info-label">Tanggal Pemesanan:</div>
            <div class="info-value">{{ $transaksi->tanggal_transaksi->format('d F Y H:i') }}</div>
        </div>
        @if($transaksi->tanggal_servis)
        <div class="info-row">
            <div class="info-label">Tanggal Servis:</div>
            <div class="info-value"><strong>{{ \Carbon\Carbon::parse($transaksi->tanggal_servis)->format('d F Y') }}</strong></div>
        </div>
        @endif
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value">
                <span class="status-badge status-{{ strtolower($transaksi->status) }}">
                    {{ $transaksi->status }}
                </span>
            </div>
        </div>
    </div>

    <div class="info-section">
        <h3 style="margin-bottom: 15px;">Data Pelanggan</h3>
        <div class="info-row">
            <div class="info-label">Nama:</div>
            <div class="info-value">{{ $transaksi->nama_pelanggan }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">No. Telepon:</div>
            <div class="info-value">{{ $transaksi->no_telepon }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jenis Kendaraan:</div>
            <div class="info-value">{{ $transaksi->jenis_kendaraan }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Plat Nomor:</div>
            <div class="info-value">{{ $transaksi->plat_nomor }}</div>
        </div>
        @if($transaksi->notes)
        <div class="info-row">
            <div class="info-label" style="vertical-align: top;">Catatan:</div>
            <div class="info-value" style="background-color: #fef3c7; padding: 8px; border-radius: 4px; border-left: 3px solid #f59e0b;">
                {{ $transaksi->notes }}
            </div>
        </div>
        @endif
    </div>

    <div class="info-section">
        <h3 style="margin-bottom: 15px;">Detail Layanan</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Layanan</th>
                    <th>Jenis Kendaraan</th>
                    <th class="text-right">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->layanans as $index => $layanan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $layanan->nama }}</td>
                    <td>{{ $layanan->jenis_kendaraan }}</td>
                    <td class="text-right">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($transaksi->spareparts && $transaksi->spareparts->count() > 0)
        <h3 style="margin-bottom: 15px; margin-top: 30px;">Detail Sparepart</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Sparepart</th>
                    <th class="text-right" style="width: 80px;">Qty</th>
                    <th class="text-right" style="width: 120px;">Harga Satuan</th>
                    <th class="text-right" style="width: 120px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->spareparts as $index => $sparepart)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sparepart->nama_sparepart }}</td>
                    <td class="text-right">{{ $sparepart->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($sparepart->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sparepart->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="total-section">
            <div class="total-row">
                <span>TOTAL PEMBAYARAN:</span>
                <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda</p>
        <p>Simpan nota ini sebagai bukti pembayaran</p>
    </div>
</body>
</html>

