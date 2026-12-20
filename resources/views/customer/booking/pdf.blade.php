
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Booking - Bliss Bali Catering & Event</title>

    <style>
        @page {
            size: A4;
            margin: 35px 38px 55px 38px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #514437;
            line-height: 1.6;
            margin: 0;
        }

        .top-line {
            height: 5px;
            background: #C5A46D;
            margin-bottom: 22px;
        }

        /* HEADER */

        .header {
            background: #394638;
            padding: 25px 27px;
            color: white;
            margin-bottom: 24px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-brand {
            width: 65%;
            vertical-align: middle;
        }

        .header-label {
            color: #D7C29A;
            font-size: 8px;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .header h1 {
            font-size: 25px;
            color: #FFFFFF;
            margin: 9px 0 4px;
        }

        .header p {
            color: #E0DED2;
            font-size: 9px;
            margin: 0;
        }

        .header-side {
            width: 35%;
            text-align: right;
            vertical-align: middle;
        }

        .header-symbol {
            font-size: 37px;
            color: #D7C29A;
            font-weight: bold;
        }

        .header-side-text {
            color: #D7C29A;
            font-size: 8px;
            letter-spacing: 1px;
        }

        /* DOCUMENT META */

        .document-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .document-meta td {
            padding: 9px 12px;
            background: #F3EEE4;
            border: 1px solid #E7DFD0;
        }

        .meta-label {
            display: block;
            color: #827666;
            font-size: 8px;
            margin-bottom: 3px;
        }

        .meta-value {
            color: #394638;
            font-size: 10px;
            font-weight: bold;
        }

        /* SECTION */

        .section {
            margin-bottom: 21px;
            page-break-inside: avoid;
        }

        .section-heading {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .section-number {
            width: 30px;
            vertical-align: middle;
        }

        .number-box {
            background: #EFE7D8;
            color: #394638;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            padding: 5px;
        }

        .section-title {
            color: #394638;
            font-size: 13px;
            font-weight: bold;
            padding-left: 9px;
            vertical-align: middle;
        }

        .section-subtitle {
            color: #827666;
            font-size: 8px;
            font-weight: normal;
        }

        .section-line {
            border-bottom: 1px solid #DCCBAE;
            margin-top: 7px;
        }

        /* INFORMATION GRID */

        .info-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px;
            margin-left: -8px;
        }

        .info-cell {
            width: 50%;
            background: #FCFAF6;
            border: 1px solid #EAE3D7;
            padding: 12px 13px;
            vertical-align: top;
        }

        .info-cell.full {
            width: 100%;
        }

        .info-label {
            color: #827666;
            font-size: 8px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #394638;
            font-size: 10px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        /* PACKAGE TABLE */

        .package-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .package-table th {
            background: #394638;
            color: #FFFFFF;
            text-align: left;
            padding: 10px 9px;
            font-size: 8px;
            font-weight: bold;
        }

        .package-table td {
            padding: 11px 9px;
            border-bottom: 1px solid #E9E1D3;
            vertical-align: top;
            font-size: 9px;
        }

        .package-table tr:nth-child(even) td {
            background: #FCFAF6;
        }

        .package-name {
            color: #394638;
            font-weight: bold;
            font-size: 10px;
        }

        .package-category {
            color: #827666;
            font-size: 8px;
        }

        .package-menu {
            color: #827666;
            font-size: 8px;
            margin-top: 5px;
        }

        .package-quantity {
            text-align: center;
            color: #394638;
            font-weight: bold;
        }

        .package-total {
            background: #EFE7D8;
            padding: 11px;
            text-align: right;
            color: #394638;
            font-size: 9px;
            font-weight: bold;
        }

        /* NOTE */

        .note-box {
            background: #F5F0E6;
            border-left: 4px solid #C5A46D;
            padding: 14px 16px;
        }

        .note-title {
            color: #394638;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .note-content {
            color: #6D6254;
            font-size: 9px;
            line-height: 1.8;
        }

        /* IMPORTANT INFORMATION */

        .confirmation-box {
            border: 1px solid #DCCBAE;
            padding: 13px 15px;
            margin-top: 24px;
            background: #FCFAF6;
            page-break-inside: avoid;
        }

        .confirmation-title {
            color: #394638;
            font-weight: bold;
            font-size: 9px;
            margin-bottom: 5px;
        }

        .confirmation-text {
            color: #827666;
            font-size: 8px;
            line-height: 1.8;
        }

        /* FOOTER */

        .footer {
            position: fixed;
            bottom: -38px;
            left: 0;
            right: 0;
            border-top: 1px solid #DCCBAE;
            padding-top: 9px;
            text-align: center;
            color: #827666;
            font-size: 7px;
        }

        .footer-brand {
            color: #394638;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }

        .bottom-accent {
            height: 4px;
            background: #C5A46D;
            margin-top: 22px;
        }
    </style>
</head>

<body>

    <div class="top-line"></div>

    {{-- HEADER --}}
    <div class="header">

        <table class="header-table">
            <tr>
                <td class="header-brand">

                    <div class="header-label">
                        BLISS BALI CATERING & EVENT
                    </div>

                    <h1>Rincian Pemesanan</h1>

                    <p>
                        Dokumen Ringkasan Permintaan Catering & Event
                    </p>

                </td>

                <td class="header-side">

                    <div class="header-symbol">✦</div>

                    <div class="header-side-text">
                        SPECIAL MOMENTS
                    </div>

                </td>
            </tr>
        </table>

    </div>

    {{-- DOCUMENT INFORMATION --}}
    <table class="document-meta">

        <tr>
            <td>
                <span class="meta-label">JENIS DOKUMEN</span>
                <span class="meta-value">Ringkasan Booking</span>
            </td>

            <td>
                <span class="meta-label">TANGGAL DOKUMEN</span>
                <span class="meta-value">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}
                </span>
            </td>

            <td>
                <span class="meta-label">STATUS</span>
                <span class="meta-value">Menunggu Konfirmasi</span>
            </td>
        </tr>

    </table>

    {{-- CUSTOMER INFORMATION --}}
    <div class="section">

        <table class="section-heading">
            <tr>
                <td class="section-number">
                    <div class="number-box">01</div>
                </td>

                <td class="section-title">
                    Informasi Pelanggan

                    <div class="section-subtitle">
                        Identitas dan kontak pemesan
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-line"></div>

        <table class="info-grid">

            <tr>
                <td class="info-cell">

                    <div class="info-label">NAMA LENGKAP</div>

                    <div class="info-value">
                        {{ $booking['nama_pelanggan'] }}
                    </div>

                </td>

                <td class="info-cell">

                    <div class="info-label">NOMOR WHATSAPP</div>

                    <div class="info-value">
                        {{ $booking['nomor_whatsapp'] }}
                    </div>

                </td>
            </tr>

        </table>

    </div>

    {{-- EVENT INFORMATION --}}
    <div class="section">

        <table class="section-heading">
            <tr>
                <td class="section-number">
                    <div class="number-box">02</div>
                </td>

                <td class="section-title">
                    Informasi Acara

                    <div class="section-subtitle">
                        Detail kegiatan dan kebutuhan catering
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-line"></div>

        <table class="info-grid">

            <tr>
                <td class="info-cell">

                    <div class="info-label">JENIS ACARA</div>

                    <div class="info-value">
                        {{ $booking['jenis_acara'] }}
                    </div>

                </td>

                <td class="info-cell">

                    <div class="info-label">ESTIMASI JUMLAH TAMU</div>

                    <div class="info-value">
                        {{ number_format($booking['jumlah_tamu'], 0, ',', '.') }} orang
                    </div>

                </td>
            </tr>

            <tr>
                <td class="info-cell">

                    <div class="info-label">TANGGAL ACARA</div>

                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($booking['tanggal_acara'])->locale('id')->translatedFormat('d F Y') }}
                    </div>

                </td>

                <td class="info-cell">

                    <div class="info-label">WAKTU ACARA</div>

                    <div class="info-value">
                        {{ $booking['waktu_acara'] }} WITA
                    </div>

                </td>
            </tr>

            <tr>
                <td class="info-cell" colspan="2">

                    <div class="info-label">LOKASI ACARA</div>

                    <div class="info-value">
                        {{ $booking['lokasi_acara'] }}
                    </div>

                </td>
            </tr>

        </table>

    </div>

    {{-- PACKAGE INFORMATION --}}
    <div class="section">

        <table class="section-heading">
            <tr>
                <td class="section-number">
                    <div class="number-box">03</div>
                </td>

                <td class="section-title">
                    Paket Catering Pilihan

                    <div class="section-subtitle">
                        Rincian paket yang dipilih pelanggan
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-line"></div>

        <table class="package-table">

            <thead>
                <tr>
                    <th style="width: 43%;">NAMA PAKET</th>
                    <th style="width: 32%;">KATEGORI</th>
                    <th style="width: 25%; text-align:center;">JUMLAH</th>
                </tr>
            </thead>

            <tbody>

                @foreach($paketCatering as $paket)

                    <tr>

                        <td>

                            <div class="package-name">
                                {{ $paket->nama_paket }}
                            </div>

                            @if($paket->itemMenu && $paket->itemMenu->count())

                                <div class="package-menu">
                                    Menu:

                                    {{ $paket->itemMenu->pluck('nama_menu')->join(', ') }}

                                </div>

                            @endif

                        </td>

                        <td>
                            <div class="package-category">
                                {{ $paket->kategori->nama_kategori ?? 'Paket Catering' }}
                            </div>
                        </td>

                        <td class="package-quantity">
                            {{ $keranjang[$paket->id] }} paket
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        <div class="package-total">

            Total:
            {{ $paketCatering->count() }} jenis paket

        </div>

    </div>

    {{-- ADDITIONAL NOTES --}}
    <div class="section">

        <table class="section-heading">
            <tr>
                <td class="section-number">
                    <div class="number-box">04</div>
                </td>

                <td class="section-title">
                    Catatan Tambahan

                    <div class="section-subtitle">
                        Kebutuhan khusus dari pelanggan
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-line"></div>

        <div class="note-box">

            <div class="note-title">
                CATATAN PELANGGAN
            </div>

            <div class="note-content">
                {{ $booking['catatan'] ?: 'Tidak ada catatan tambahan.' }}
            </div>

        </div>

    </div>

    {{-- CONFIRMATION --}}
    <div class="confirmation-box">

        <div class="confirmation-title">
            Informasi dan Konfirmasi
        </div>

        <div class="confirmation-text">

            Dokumen ini merupakan ringkasan permintaan layanan
            catering dan event yang diajukan oleh pelanggan.
            Tim Bliss Bali Catering & Event akan menghubungi
            pelanggan untuk melakukan konfirmasi lebih lanjut.

            <br><br>

            Dokumen ini bukan merupakan bukti pembayaran
            maupun konfirmasi bahwa pesanan telah disetujui.

        </div>

    </div>

    <div class="bottom-accent"></div>

    {{-- FOOTER --}}
    <div class="footer">

        <div class="footer-brand">
            BLISS BALI CATERING & EVENT
        </div>

        Dokumen resmi ringkasan permintaan catering.
        <br>

        &copy; {{ date('Y') }} Bliss Bali Catering & Event.
        All Rights Reserved.

    </div>

</body>
</html>
