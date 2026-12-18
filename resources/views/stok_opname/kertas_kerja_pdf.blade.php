<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Kertas Kerja Stock Opname - {{ $opname->kode_opname }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 14mm 18mm 14mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif;
            font-size: 9pt;
            color: #111827;
            line-height: 1.4;
            padding: 6px 10px;
        }

        .header-box {
            width: 100%;
            border-bottom: 2px solid #111827;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .title {
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .subtitle {
            font-size: 8.5pt;
            color: #374151;
            margin-top: 2px;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }

        .meta-table td {
            padding: 6px 10px;
            font-size: 8.5pt;
        }

        .grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .grid-table thead {
            display: table-header-group;
        }

        .grid-table tr {
            page-break-inside: avoid;
        }

        .grid-table th,
        .grid-table td {
            border: 1px solid #94a3b8;
            padding: 6px 8px;
            font-size: 8.5pt;
        }

        .grid-table thead th {
            background-color: #111827;
            color: #ffffff;
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 700;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            page-break-inside: avoid;
        }

        .sign-table td {
            width: 50%;
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: center;
        }

        .sign-space {
            height: 45px;
        }
    </style>
</head>

<body>
    <div class="header-box">
        <div class="title">Kertas Kerja Stock Opname (KKSO)</div>
        <div class="subtitle">
            <strong>{{ $tenant->nama_toko ?? 'Unit Usaha' }}</strong> &bull;
            Metode: {{ $blindMode ? 'Blind Count (Hitungan Fisik Murni)' : 'Dengan Pembanding Stok Sistem' }}
        </div>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>No. Sesi:</strong> {{ $opname->kode_opname }}</td>
            <td><strong>Cabang:</strong> {{ $opname->cabang->nama_cabang ?? '-' }}</td>
            <td class="text-right"><strong>Tanggal:</strong>
                {{ $opname->tanggal_opname->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <table class="grid-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 16%;">Kode</th>
                <th style="width: 34%;">Nama Produk</th>
                <th class="text-center" style="width: 12%;">Stok Sistem</th>
                <th class="text-center" style="width: 14%;">Hitungan Fisik</th>
                <th style="width: 18%;">Catatan / Lokasi Rak</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($opname->details as $i => $detail)
                @php
                    $namaProduk = $detail->nama_produk;
                    $kodeProduk = $detail->kode_produk ?: '-';
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $kodeProduk }}</td>
                    <td class="font-bold">{{ $namaProduk }}</td>
                    <td class="text-center font-bold">
                        {{ $blindMode ? '---' : number_format($detail->stok_sistem) }}
                    </td>
                    <td class="text-center" style="height: 24px;"></td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="sign-table">
        <tr>
            <td>
                <div style="font-size: 8pt; color: #4b5563;">Dihitung Fisik Oleh,</div>
                <div class="font-bold" style="font-size: 8.5pt;">Petugas Lapangan / Kasir</div>
                <div class="sign-space"></div>
                <div style="font-size: 8pt;">( ........................................ )</div>
            </td>
            <td>
                <div style="font-size: 8pt; color: #4b5563;">Diverifikasi Oleh,</div>
                <div class="font-bold" style="font-size: 8.5pt;">Kepala Cabang / Admin</div>
                <div class="sign-space"></div>
                <div style="font-size: 8pt;">( ........................................ )</div>
            </td>
        </tr>
    </table>
</body>

</html>
