<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Booking {{ $booking->booking_code }}</title>
    <style>
        body {
            font-family: sans-serif;
            color: #334155;
            margin: 0;
            padding: 0;
            font-size: 14px;
        }
        .ticket-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        .header {
            background-color: #2563eb;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #bfdbfe;
        }
        .content {
            padding: 25px;
        }
        .code-section {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px dashed #e2e8f0;
            margin-bottom: 20px;
        }
        .code-title {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .code-value {
            font-size: 26px;
            font-weight: bold;
            color: #0f172a;
            margin: 5px 0;
            letter-spacing: 2px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: bold;
            margin-top: 5px;
        }
        .status-paid {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .details-table td {
            padding: 8px 0;
            vertical-align: top;
        }
        .label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            font-weight: bold;
        }
        .value {
            font-weight: bold;
            color: #334155;
        }
        .value-blue {
            color: #2563eb;
            font-weight: bold;
        }
        .total-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        .total-box table {
            width: 100%;
        }
        .total-label {
            font-weight: bold;
            color: #475569;
        }
        .total-price {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            text-align: right;
        }
        .qr-section {
            text-align: center;
            margin-top: 15px;
        }
        .qr-code {
            margin-bottom: 8px;
        }
        .qr-help {
            font-size: 11px;
            color: #94a3b8;
            max-width: 300px;
            margin: 0 auto;
            line-height: 1.4;
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 15px 25px;
            text-align: center;
            font-size: 11px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="ticket-container">
        <!-- Header -->
        <div class="header">
            <h1>{{ $site_name }}</h1>
            <p>BUKTI BOOKING TIKET MASUK RESMI</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Code & Status -->
            <div class="code-section">
                <span class="code-title">Kode Booking</span>
                <div class="code-value">{{ $booking->booking_code }}</div>
                
                @if($booking->status == 'paid')
                    <span class="status-badge status-paid">LUNAS</span>
                @elseif($booking->status == 'cancelled')
                    <span class="status-badge status-cancelled">BATAL</span>
                @else
                    <span class="status-badge status-pending">MENUNGGU PEMBAYARAN</span>
                @endif
            </div>

            <!-- Details -->
            <table class="details-table">
                <tr>
                    <td width="50%">
                        <span class="label">Jenis Tiket</span><br>
                        <span class="value">{{ $booking->ticket->name }}</span>
                    </td>
                    <td width="50%">
                        <span class="label">Nama Pemesan</span><br>
                        <span class="value">{{ $booking->customer_name }}</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span class="label">Tanggal Kunjungan</span><br>
                        <span class="value-blue">{{ $booking->visit_date->format('d M Y') }}</span>
                    </td>
                    <td>
                        <span class="label">Jumlah Pengunjung</span><br>
                        <span class="value">{{ $booking->quantity }} Orang</span>
                    </td>
                </tr>
                <tr>
                    <td>
                        <span class="label">Nomor WhatsApp / HP</span><br>
                        <span class="value">{{ $booking->customer_phone }}</span>
                    </td>
                    <td>
                        <span class="label">Alamat Email</span><br>
                        <span class="value">{{ $booking->customer_email }}</span>
                    </td>
                </tr>
            </table>

            <!-- Total Harga -->
            <div class="total-box">
                <table>
                    <tr>
                        <td>
                            <span class="total-label">Total Pembayaran</span><br>
                            <span style="font-size: 11px; color: #94a3b8;">Bayar di loket pintu masuk</span>
                        </td>
                        <td class="total-price">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>

            <!-- QR Code -->
            <div class="qr-section">
                <div class="qr-code">
                    <img src="{{ $qrcodeDataUri }}" alt="QR Code" width="120" height="120">
                </div>
                <p class="qr-help">
                    Pindai kode QR di atas atau tunjukkan nomor booking kepada petugas loket untuk proses validasi masuk.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            {{ $site_name }} &bull; {{ $site_address }}<br>
            Hubungi Kami: {{ $site_phone }} &bull; Email: {{ $site_email }}
        </div>
    </div>

</body>
</html>
