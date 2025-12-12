<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak QR - {{ $item->nama_aset }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        body {
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f6f9;
        }

        /* Container Label Utama */
        .label-card {
            width: 320px;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
            position: relative;
        }

        /* Header dengan Garis Warna Pertamina (Merah/Hijau/Biru) */
        .header-stripe {
            height: 6px;
            width: 100%;
            background: linear-gradient(to right, #ed1c24 33%, #00a651 33%, #00a651 66%, #005596 66%);
        }

        .content {
            padding: 25px 20px;
        }

        /* Logo */
        .logo-img {
            max-width: 140px;
            height: auto;
            margin-bottom: 5px;
        }

        .company-name {
            font-size: 10px;
            font-weight: bold;
            color: #005596;
            /* Biru Pertamina */
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        /* Nama Aset */
        .asset-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            line-height: 1.2;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .asset-type {
            font-size: 12px;
            color: #666;
            background-color: #f0f0f0;
            padding: 2px 8px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 15px;
        }

        /* QR Code Area */
        .qr-wrapper {
            margin: 10px auto;
            display: flex;
            justify-content: center;
        }

        /* Kode Aset Box */
        .asset-code-box {
            font-family: 'Courier New', monospace;
            font-size: 18px;
            font-weight: bold;
            color: #000;
            border: 2px solid #000;
            padding: 5px 15px;
            display: inline-block;
            margin-top: 5px;
            border-radius: 4px;
        }

        /* Footer Info */
        .footer-info {
            margin-top: 20px;
            font-size: 11px;
            color: #555;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }

        .footer-info strong {
            color: #000;
        }

        /* Tombol Cetak (Hanya tampil di layar) */
        .btn-print {
            display: block;
            width: 100%;
            background-color: #005596;
            color: white;
            border: none;
            padding: 15px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            transition: background 0.3s;
        }

        .btn-print:hover {
            background-color: #003f70;
        }

        /* ================= MEDIA PRINT ================= */
        @media print {
            body {
                background: none;
                height: auto;
                display: block;
            }

            .label-card {
                box-shadow: none;
                border: 1px solid #000;
                /* Border tegas untuk hasil print */
                border-radius: 0;
                width: 100%;
                max-width: 350px;
                /* Batasi lebar agar pas di kertas label */
                margin: 0 auto;
                page-break-inside: avoid;
            }

            .btn-print {
                display: none !important;
            }

            /* Pastikan background warna tercetak (Chrome/Edge) */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

    <div class="label-card">
        {{-- Garis Dekorasi --}}
        <div class="header-stripe"></div>

        <div class="content">
            {{-- LOGO PERTAMINA --}}
            {{-- Pastikan file ada di public/images/logo.png --}}
            <img src="{{ asset('images/logo.png') }}" alt="Logo Pertamina" class="logo-img">

            <div class="company-name">Integrated Terminal Banjarmasin</div>

            {{-- Nama & Tipe Aset --}}
            <div class="asset-title">{{ $item->nama_aset }}</div>
            <div class="asset-type">{{ $item->tipe_sarpras }}</div>

            {{-- QR Code --}}
            <div class="qr-wrapper">
                {{-- Generate QR --}}
                {!! QrCode::size(160)->margin(0)->generate($item->kode_qr) !!}
            </div>

            {{-- Kode Aset --}}
            <div class="asset-code-box">{{ $item->kode_qr }}</div>

            {{-- Footer Lokasi --}}
            <div class="footer-info">
                Lokasi Penempatan:<br>
                <strong>{{ $item->lokasi }}</strong>
            </div>
        </div>

        {{-- Tombol Print --}}
        <button class="btn-print" onclick="window.print()">
            🖨️ Cetak Label QR
        </button>
    </div>

</body>

</html>