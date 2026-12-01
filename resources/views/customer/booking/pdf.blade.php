<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Ringkasan Booking Bliss Bali</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #494136;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            padding-bottom: 18px;
            border-bottom: 2px solid #B7832F;
            margin-bottom: 25px;
        }

        .brand {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #A66A00;
        }

        .header h1 {
            font-size: 24px;
            margin: 8px 0 3px;
        }

        .header p {
            margin: 0;
            color: #917B5B;
        }

        .section {
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #76501B;
            padding-bottom: 8px;
            border-bottom: 1px solid #E9D7B9;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table td {
            padding: 7px 5px;
            vertical-align: top;
        }

        .data-table td:first-child {
            width: 35%;
            color: #917B5B;
        }

        .package-table th {
            background: #F3EBDD;
            color: #76501B;
            text-align: left;
            padding: 9px 8px;
        }

        .package-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #E9D7B9;
            vertical-align: top;
        }

        .package-table th:last-child,
        .package-table td:last-child {
            text-align: center;
            width: 18%;
        }

        .note {
            background: #F7F0E5;
            padding: 12px;
            border-left: 3px solid #B7832F;
        }

        .footer {
            margin-top: 35px;
            padding-top: 12px;
            border-top: 1px solid #E9D7B9;
            text-align: center;
            font-size: 9px;
            color: #917B5B;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="brand">
            BLISS BALI CATERING & EVENT
        </div>

        <h1>Rincian Pesanan</h1>

        <p>Informasi Permintaan Layanan Catering & Event</p>
    </div>

    <div class="section">

        <div class="section-title">
            Informasi Pelanggan
        </div>

        <table class="data-table">
            <tr>
                <td>Nama Lengkap</td>
                <td>: {{ $booking['nama_pelanggan'] }}</td>
            </tr>

            <tr>
                <td>Nomor WhatsApp</td>
                <td>: {{ $booking['nomor_whatsapp'] }}</td>
            </tr>
        </table>

    </div>

    <div class="section">

        <div class="section-title">
            Informasi Acara
        </div>

        <table class="data-table">
            <tr>
                <td>Jenis Acara</td>
                <td>: {{ $booking['jenis_acara'] }}</td>
            </tr>

            <tr>
                <td>Tanggal Acara</td>
                <td>:
                    {{ \Carbon\Carbon::parse($booking['tanggal_acara'])->translatedFormat('d F Y') }}
                </td>
            </tr>

            <tr>
                <td>Waktu Acara</td>
                <td>: {{ $booking['waktu_acara'] }} WITA</td>
            </tr>

            <tr>
                <td>Estimasi Jumlah Tamu</td>
                <td>: {{ number_format($booking['jumlah_tamu'], 0, ',', '.') }} orang</td>
            </tr>

            <tr>
                <td>Lokasi Acara</td>
                <td>: {{ $booking['lokasi_acara'] }}</td>
            </tr>
        </table>

    </div>

    <div class="section">

        <div class="section-title">
            Paket Catering yang Dipilih
        </div>

        <table class="package-table">

            <thead>
                <tr>
                    <th>Nama Paket</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>

                @foreach($paketCatering as $paket)
                    <tr>
                        <td>{{ $paket->nama_paket }}</td>

                        <td>
                            {{ $paket->kategori->nama_kategori ?? 'Paket Catering' }}
                        </td>

                        <td>
                            {{ $keranjang[$paket->id] }} paket
                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>

    </div>

    <div class="section">

        <div class="section-title">
            Catatan Tambahan
        </div>

        <div class="note">
            {{ $booking['catatan'] ?: 'Tidak ada catatan tambahan.' }}
        </div>

    </div>

    <div class="footer">
        Dokumen ini merupakan ringkasan permintaan booking dan bukan bukti pembayaran.
        <br>
        &copy; {{ date('Y') }} Bliss Bali Catering & Event.
        All Rights Reserved.
    </div>

</body>
</html>
