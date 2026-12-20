<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Pesanan - {{ $pesanan->kode_pesanan }}</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #39342d;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #b58b50;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo {
            width: 90px;
            height: auto;
            margin-bottom: 5px;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #a77b3d;
            letter-spacing: 2px;
        }

        .subtitle {
            font-size: 10px;
            color: #777;
            letter-spacing: 1px;
        }

        .document-title {
            text-align: center;
            margin: 20px 0;
        }

        .document-title h2 {
            font-size: 17px;
            margin-bottom: 5px;
            color: #39342d;
        }

        .order-code {
            font-size: 13px;
            font-weight: bold;
            color: #a77b3d;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            margin-top: 8px;
            background: #f4ead9;
            color: #8a642e;
            font-weight: bold;
            border-radius: 3px;
        }

        .section-title {
            background: #f5efe5;
            color: #8a642e;
            padding: 8px 10px;
            font-weight: bold;
            margin-top: 18px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px;
            vertical-align: top;
        }

        .info-table td:first-child {
            width: 32%;
            color: #777;
        }

        .detail-table th {
            background: #b58b50;
            color: white;
            padding: 9px;
            text-align: left;
        }

        .detail-table td {
            border-bottom: 1px solid #e8e1d7;
            padding: 9px;
        }

        .detail-table th:last-child,
        .detail-table td:last-child {
            text-align: center;
            width: 20%;
        }

        .note {
            margin-top: 25px;
            padding: 10px;
            background: #faf7f1;
            border-left: 3px solid #b58b50;
            font-size: 10px;
            color: #666;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #e8e1d7;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <img
            src="{{ public_path('images/bliss-logo.png') }}"
            class="logo"
        >

        <div class="brand">BLISS BALI</div>
        <div class="subtitle">CATERING & EVENT</div>
    </div>

    <div class="document-title">
        <h2>DOKUMEN PESANAN</h2>

        <div class="order-code">
            {{ $pesanan->kode_pesanan }}
        </div>

        @php
            $statusLabels = [
                'menunggu_konfirmasi' => 'MENUNGGU KONFIRMASI',
                'dikonfirmasi' => 'DIKONFIRMASI',
                'ditolak' => 'DITOLAK',
                'dibatalkan' => 'DIBATALKAN',
                'selesai' => 'SELESAI',
            ];
        @endphp

        <div class="status">
            {{ $statusLabels[$pesanan->status] ?? strtoupper($pesanan->status) }}
        </div>
    </div>

    <div class="section-title">
        INFORMASI PELANGGAN
    </div>

    <table class="info-table">
        <tr>
            <td>Nama Pelanggan</td>
            <td>: {{ $pesanan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <td>Nomor WhatsApp</td>
            <td>: {{ $pesanan->no_whatsapp }}</td>
        </tr>
    </table>

    <div class="section-title">
        INFORMASI ACARA
    </div>

    <table class="info-table">
        <tr>
            <td>Jenis Acara</td>
            <td>: {{ $pesanan->jenis_acara }}</td>
        </tr>
        <tr>
            <td>Tanggal Acara</td>
            <td>: {{ $pesanan->tanggal_acara->format('d F Y') }}</td>
        </tr>
        <tr>
            <td>Waktu Acara</td>
            <td>: {{ $pesanan->waktu_acara ?: '-' }}</td>
        </tr>
        <tr>
            <td>Jumlah Tamu</td>
            <td>: {{ number_format($pesanan->jumlah_tamu, 0, ',', '.') }} orang</td>
        </tr>
        <tr>
            <td>Lokasi Acara</td>
            <td>: {{ $pesanan->lokasi_acara }}</td>
        </tr>
        <tr>
            <td>Catatan</td>
            <td>: {{ $pesanan->catatan ?: '-' }}</td>
        </tr>
    </table>

    <div class="section-title">
        RINCIAN PAKET CATERING
    </div>

    <table class="detail-table">
        <thead>
            <tr>
                <th>Nama Paket</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pesanan->detailPesanan as $detail)
                <tr>
                    <td>{{ $detail->nama_paket }}</td>
                    <td>{{ $detail->jumlah }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">
        <strong>Informasi:</strong>
        Dokumen ini merupakan ringkasan data pesanan yang tercatat
        pada sistem Bliss Bali Catering & Event. Status pesanan
        mengikuti hasil pemeriksaan dan pembaruan oleh pihak admin.
    </div>

    <div class="footer">
        BLISS BALI CATERING & EVENT<br>
        Terima kasih telah mempercayakan kebutuhan acara Anda kepada kami.
    </div>

</body>
</html>
