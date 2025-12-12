<!DOCTYPE html>
<html>

<head>
    <title>Laporan Sarpras</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .badge-danger {
            color: red;
            font-weight: bold;
        }

        .badge-success {
            color: green;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laporan Checklist Sarpras</h2>
        {{-- Menampilkan Label Periode jika dikirim dari Controller --}}
        <p>{{ $periodeLabel ?? 'Laporan Periode' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 25%">Aset & Lokasi</th>
                <th style="width: 15%">Petugas</th>
                <th style="width: 10%">Jenis Cek</th>
                <th style="width: 30%">Kondisi / Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $index => $row)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y') }}<br>
                    <small>{{ \Carbon\Carbon::parse($row->created_at)->format('H:i') }}</small>
                </td>
                <td>
                    <strong>{{ $row->sarpras->nama_aset ?? 'Aset Terhapus' }}</strong><br>
                    <small>{{ $row->sarpras->lokasi ?? '-' }}</small><br>
                    <small>({{ $row->sarpras->kode_qr ?? '-' }})</small>
                </td>
                <td>{{ $row->pegawai->nama ?? 'Unknown' }}</td>
                <td>{{ $row->jenis_cek }}</td>
                <td>
                    @if($row->keterangan_umum)
                    <span class="badge-danger">PERLU PERBAIKAN</span><br>
                    <i>"{{ $row->keterangan_umum }}"</i>
                    @else
                    <span class="badge-success">BAIK / NORMAL</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">
                    Tidak ada data checklist pada periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak otomatis oleh Sistem Sarpras pada: {{ date('d F Y H:i') }}</p>
    </div>

</body>

</html>