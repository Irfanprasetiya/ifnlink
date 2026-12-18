<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Berita Acara Stok Opname - {{ $opname->kode_opname }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 14mm 20mm 14mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif;
            font-size: 8.5pt;
            color: #111827;
            line-height: 1.45;
            padding: 6px 10px;
        }

        .letterhead {
            width: 100%;
            border-bottom: 2.5px solid #111827;
            padding-bottom: 10px;
            margin-bottom: 4px;
        }

        .letterhead-thin {
            width: 100%;
            border-bottom: 0.75px solid #111827;
            margin-bottom: 14px;
        }

        .company-name {
            font-size: 14pt;
            font-weight: 800;
            text-transform: uppercase;
        }

        .company-sub {
            font-size: 8pt;
            color: #4b5563;
            margin-top: 2px;
        }

        .doc-badge {
            display: inline-block;
            border: 1.5px solid #111827;
            font-size: 7.5pt;
            font-weight: 800;
            text-transform: uppercase;
            padding: 3px 8px;
        }

        .doc-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .doc-box td {
            padding: 9px 11px;
            vertical-align: top;
            font-size: 8.5pt;
        }

        .section-heading {
            font-size: 9pt;
            font-weight: 800;
            text-transform: uppercase;
            margin: 14px 0 6px 0;
            padding-bottom: 3px;
            border-bottom: 1.5px solid #111827;
        }

        .formal-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .formal-table thead {
            display: table-header-group;
        }

        .formal-table tr {
            page-break-inside: avoid;
        }

        .formal-table th,
        .formal-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
            font-variant-numeric: tabular-nums;
        }

        .formal-table thead th {
            background-color: #1e293b;
            color: #ffffff;
            border-color: #1e293b;
            font-size: 7pt;
            text-transform: uppercase;
            text-align: left;
        }

        .formal-table tbody td {
            font-size: 8pt;
        }

        .formal-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .formal-table tfoot td {
            background-color: #f1f5f9;
            font-weight: 800;
            font-size: 8.5pt;
            border-top: 1.5px solid #1e293b;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .font-bold {
            font-weight: 700 !important;
        }

        .text-positive {
            color: #065f46 !important;
        }

        .text-negative {
            color: #b91c1c !important;
        }

        .sign-section {
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 10px;
        }

        .sign-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: center;
        }

        .sign-space {
            height: 48px;
        }

        .sign-name {
            font-size: 8pt;
            font-weight: 800;
            border-top: 1px solid #111827;
            display: inline-block;
            padding-top: 3px;
            min-width: 115px;
        }

        .doc-footer {
            position: fixed;
            bottom: -13mm;
            left: 10px;
            right: 10px;
            border-top: 1px solid #94a3b8;
            padding-top: 5px;
            font-size: 7.5pt;
            color: #4b5563;
        }
    </style>
</head>

<body>
    @php
        $totalItem = $opname->details->count();
        $itemKlop = $opname->details->where('selisih', 0)->count();
        $itemPlus = $opname->details->where('selisih', '>', 0)->count();
        $itemMinus = $opname->details->where('selisih', '<', 0)->count();
        $netNilaiSelisih = $opname->details->sum('nilai_selisih');
    @endphp

    <div class="letterhead">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td>
                    <div class="company-name">{{ $tenant->nama_toko ?? 'NAMA BADAN USAHA / TOKO' }}</div>
                    <div class="company-sub">{{ $tenant->alamat ?? 'Unit Layanan Keuangan & Perdagangan Ritel' }}</div>
                </td>
                <td style="text-align: right; vertical-align: top;">
                    <span class="doc-badge">Berita Acara Resmi</span>
                </td>
            </tr>
        </table>
    </div>
    <div class="letterhead-thin"></div>

    <table class="doc-box">
        <tr>
            <td style="width: 55%;">
                <div style="font-size: 11pt; font-weight: 800; text-transform: uppercase; margin-bottom: 3px;">
                    Berita Acara Hasil Stok Opname
                </div>
                <div style="font-size: 8pt; color: #4b5563;">
                    Laporan rekonsiliasi stok sistem, penghitungan fisik, dan perhitungan nilai selisih persediaan.
                </div>
            </td>
            <td style="width: 45%; border-left: 1px solid #cbd5e1;">
                <strong>No. Dokumen:</strong> {{ $opname->kode_opname }}<br>
                <strong>Cabang:</strong> {{ $opname->cabang->nama_cabang ?? '-' }}<br>
                <strong>Tanggal Opname:</strong>
                {{ $opname->tanggal_opname->locale('id')->translatedFormat('d F Y') }}<br>
                <strong>Status:</strong> {{ $opname->status === 'approved' ? 'DISAHKAN (FINAL)' : 'DRAFT' }}
            </td>
        </tr>
    </table>

    <div class="section-heading">I. Ringkasan Hasil Rekonsiliasi</div>
    <table class="formal-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 20%;">Produk Diperiksa</th>
                <th class="text-center" style="width: 18%;">Sesuai (Klop)</th>
                <th class="text-center" style="width: 18%;">Selisih Lebih (+)</th>
                <th class="text-center" style="width: 18%;">Selisih Kurang (-)</th>
                <th class="text-right" style="width: 26%;">Total Nilai Selisih (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center font-bold">{{ number_format($totalItem) }} Item</td>
                <td class="text-center font-bold text-positive">{{ number_format($itemKlop) }} Item</td>
                <td class="text-center font-bold">{{ number_format($itemPlus) }} Item</td>
                <td class="text-center font-bold {{ $itemMinus > 0 ? 'text-negative' : '' }}">
                    {{ number_format($itemMinus) }} Item</td>
                <td
                    class="text-right font-bold {{ $netNilaiSelisih < 0 ? 'text-negative' : ($netNilaiSelisih > 0 ? 'text-positive' : '') }}">
                    {{ $netNilaiSelisih < 0 ? '-Rp ' . number_format(abs($netNilaiSelisih), 0, ',', '.') : ($netNilaiSelisih > 0 ? '+Rp ' . number_format($netNilaiSelisih, 0, ',', '.') : 'Rp 0') }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="section-heading">II. Rincian Perbandingan Stok Sistem, Fisik &amp; Nilai Rupiah</div>
    <table class="formal-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 28%;">Nama Produk</th>
                <th class="text-right" style="width: 10%;">Sistem</th>
                <th class="text-right" style="width: 10%;">Fisik</th>
                <th class="text-right" style="width: 9%;">Selisih</th>
                <th class="text-right" style="width: 12%;">HPP / Modal</th>
                <th class="text-right" style="width: 13%;">Nilai Selisih</th>
                <th style="width: 13%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($opname->details as $i => $detail)
                @php
                    $namaProduk = $detail->nama_produk;
                    $selisih = (int) $detail->selisih;
                    $hargaModal = (int) ($detail->harga_modal ?? 0);
                    $nilaiSelisih = (int) ($detail->nilai_selisih ?? $selisih * $hargaModal);
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="font-bold">{{ $namaProduk }}</td>
                    <td class="text-right">{{ number_format($detail->stok_sistem) }}</td>
                    <td class="text-right font-bold">{{ number_format($detail->stok_aktual ?? 0) }}</td>
                    <td
                        class="text-right font-bold {{ $selisih === 0 ? '' : ($selisih > 0 ? 'text-positive' : 'text-negative') }}">
                        {{ $selisih > 0 ? '+' . number_format($selisih) : number_format($selisih) }}
                    </td>
                    <td class="text-right">Rp {{ number_format($hargaModal, 0, ',', '.') }}</td>
                    <td
                        class="text-right font-bold {{ $nilaiSelisih === 0 ? '' : ($nilaiSelisih > 0 ? 'text-positive' : 'text-negative') }}">
                        @if ($nilaiSelisih === 0)
                            Rp 0
                        @elseif ($nilaiSelisih > 0)
                            +Rp {{ number_format($nilaiSelisih, 0, ',', '.') }}
                        @else
                            -Rp {{ number_format(abs($nilaiSelisih), 0, ',', '.') }}
                        @endif
                    </td>
                    <td>{{ $detail->keterangan ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right">TOTAL NILAI SELISIH / KERUGIAN</td>
                <td
                    class="text-right {{ $netNilaiSelisih < 0 ? 'text-negative' : ($netNilaiSelisih > 0 ? 'text-positive' : '') }}">
                    {{ $netNilaiSelisih < 0 ? '-Rp ' . number_format(abs($netNilaiSelisih), 0, ',', '.') : ($netNilaiSelisih > 0 ? '+Rp ' . number_format($netNilaiSelisih, 0, ',', '.') : 'Rp 0') }}
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    @if ($opname->catatan)
        <p style="font-size: 8.5pt; margin-bottom: 10px;">
            <strong>Catatan:</strong> {{ $opname->catatan }}
        </p>
    @endif

    <div class="sign-section">
        <p style="font-size: 8pt; color: #374151; font-style: italic;">
            Demikian berita acara stok opname ini dibuat berdasarkan penghitungan fisik yang sebenarnya untuk
            dipergunakan sebagai dasar penyesuaian persediaan.
        </p>
        <table class="sign-table">
            <tr>
                <td>
                    <div style="font-size: 7.5pt; color: #4b5563; text-transform: uppercase;">Dihitung Oleh,</div>
                    <div class="font-bold" style="font-size: 8.5pt;">Petugas / Kasir</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $opname->user->name ?? '( .............................. )' }}</div>
                </td>
                <td>
                    <div style="font-size: 7.5pt; color: #4b5563; text-transform: uppercase;">Disahkan Oleh,</div>
                    <div class="font-bold" style="font-size: 8.5pt;">Kepala Cabang / Admin</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $opname->approver->name ?? '( .............................. )' }}</div>
                </td>
                <td>
                    <div style="font-size: 7.5pt; color: #4b5563; text-transform: uppercase;">Mengetahui,</div>
                    <div class="font-bold" style="font-size: 8.5pt;">Pemilik Usaha</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">( .............................. )</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="doc-footer">
        Dicetak melalui <strong>Omzetly.id</strong> pada
        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y H:i') }} WIB
    </div>
</body>

</html>
