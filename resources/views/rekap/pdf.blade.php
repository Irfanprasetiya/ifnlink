<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Rekapitulasi Keuangan - {{ $tanggal ?? '' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 15mm 20mm 15mm;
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
            line-height: 1.45;
            padding: 8px 12px;
        }

        /* Kop Surat / Identitas Badan Usaha */
        .letterhead {
            width: 100%;
            border-bottom: 2.5px solid #111827;
            padding-bottom: 10px;
            margin-bottom: 4px;
        }

        .letterhead-thin-line {
            width: 100%;
            border-bottom: 0.75px solid #111827;
            margin-bottom: 14px;
        }

        .letterhead-table {
            width: 100%;
            border-collapse: collapse;
        }

        .company-name {
            font-size: 16pt;
            font-weight: 800;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .company-sub {
            font-size: 8pt;
            color: #4b5563;
            margin-top: 2px;
            line-height: 1.4;
        }

        .doc-classification {
            text-align: right;
            vertical-align: top;
        }

        .doc-status-badge {
            display: inline-block;
            border: 1.5px solid #111827;
            color: #111827;
            font-size: 7.5pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 3px 8px;
        }

        /* Judul & Metadata Dokumen */
        .doc-header-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .doc-header-box td {
            padding: 10px 12px;
            vertical-align: top;
        }

        .doc-title {
            font-size: 12pt;
            font-weight: 800;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 3px;
        }

        .doc-desc {
            font-size: 8pt;
            color: #4b5563;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-table td {
            padding: 1.5px 0;
            font-size: 8pt;
            color: #374151;
        }

        .meta-label {
            font-weight: 700;
            color: #111827;
            width: 92px;
        }

        /* Judul Bagian */
        .section-heading {
            font-size: 9.5pt;
            font-weight: 800;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 16px 0 6px 0;
            padding-bottom: 3px;
            border-bottom: 1.5px solid #111827;
        }

        /* Tabel Standar Akuntansi */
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
            padding: 6px 9px;
            font-variant-numeric: tabular-nums;
        }

        .formal-table thead th {
            background-color: #1e293b;
            color: #ffffff;
            border-color: #1e293b;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-align: left;
        }

        .formal-table tbody td {
            font-size: 8.5pt;
            color: #111827;
        }

        .formal-table tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .formal-table tfoot td {
            background-color: #f1f5f9;
            border-top: 1.5px solid #111827;
            border-bottom: 2px solid #111827;
            font-size: 8.5pt;
            font-weight: 800;
            color: #111827;
        }

        /* Grid 2 Kolom untuk Ringkasan Keuangan & Operasional */
        .two-col-layout {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            table-layout: fixed;
        }

        .two-col-layout>tbody>tr>td {
            vertical-align: top;
            padding: 0;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 6px 9px;
            border: 1px solid #1e293b;
            text-align: left;
        }

        .summary-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 9px;
            font-size: 8.5pt;
            color: #111827;
            font-variant-numeric: tabular-nums;
        }

        .summary-table tr.highlight-row td {
            background-color: #f1f5f9;
            font-weight: 800;
            border-top: 1.5px solid #111827;
            border-bottom: 1.5px solid #111827;
        }

        /* Blok Tanda Tangan & Pengesahan */
        .sign-section {
            margin-top: 18px;
            page-break-inside: avoid;
        }

        .declaration-text {
            font-size: 8pt;
            color: #374151;
            font-style: italic;
            margin-bottom: 12px;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .sign-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: center;
            vertical-align: top;
        }

        .sign-role {
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            color: #4b5563;
            letter-spacing: 0.3px;
        }

        .sign-title {
            font-size: 8.5pt;
            font-weight: 800;
            color: #111827;
            margin-top: 2px;
        }

        .sign-space {
            height: 52px;
        }

        .sign-name {
            font-size: 8.5pt;
            font-weight: 800;
            color: #111827;
            border-top: 1px solid #111827;
            display: inline-block;
            padding-top: 3px;
            min-width: 130px;
        }

        .sign-date {
            font-size: 7.5pt;
            color: #6b7280;
            margin-top: 2px;
        }

        /* Utilitas */
        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .font-bold {
            font-weight: 700 !important;
        }

        .font-extrabold {
            font-weight: 800 !important;
        }

        .text-positive {
            color: #065f46 !important;
        }

        .text-negative {
            color: #b91c1c !important;
        }

        .text-muted {
            color: #6b7280 !important;
        }

        /* Footer Resmi + Nomor Halaman */
        .doc-footer {
            position: fixed;
            bottom: -13mm;
            left: 12px;
            right: 12px;
            border-top: 1px solid #94a3b8;
            padding-top: 5px;
            font-size: 7.5pt;
            color: #4b5563;
        }

        .doc-footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .page-number:before {
            content: counter(page);
        }

        @media print {

            .doc-header-box,
            .formal-table thead th,
            .formal-table tbody tr:nth-child(even) td,
            .formal-table tfoot td,
            .summary-table th,
            .summary-table tr.highlight-row td {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    @php
        try {
            $carbonTanggal = \Carbon\Carbon::parse($tanggal ?? now());
        } catch (\Exception $e) {
            $carbonTanggal = now();
        }

        $tanggalFormatted = $carbonTanggal->locale('id')->translatedFormat('d F Y');
        $kodeTanggal = $carbonTanggal->format('Ymd');
        $nomorDokumen =
            $nomorDokumen ?? 'RKP/' . $kodeTanggal . '/' . str_pad((string) ($tenant->id ?? 1), 3, '0', STR_PAD_LEFT);

        $profit = ($totalOmzet ?? 0) - ($totalPengeluaran ?? 0);
        $totalNonKas = ($totalTransfer ?? 0) + ($totalTarikTunai ?? 0) + ($totalNumpang ?? 0);
        $rataOmzet = $totalNonKas > 0 ? ($totalOmzet ?? 0) / $totalNonKas : 0;

        $stokMenipis = (int) ($stokMenipisCount ?? 0);
        $returPending = (int) ($returPendingCount ?? 0);

        $listBank = collect($rekapBank ?? []);
        $listCabang = collect($rekapCabang ?? []);
        $listUser = collect($rekapUser ?? []);
    @endphp

    {{-- 1. KOP BADAN USAHA / TOKO --}}
    <div class="letterhead">
        <table class="letterhead-table" cellspacing="0" cellpadding="0">
            <tr>
                <td style="width: 72%; vertical-align: top;">
                    <div class="company-name">{{ $tenant->nama_toko ?? 'NAMA BADAN USAHA / TOKO' }}</div>
                    <div class="company-sub">
                        {{ $tenant->alamat ?? 'Unit Layanan Keuangan Digital & Perdagangan Ritel' }}
                        @if (!empty($tenant->telepon) || !empty($tenant->email))
                            <br>
                            @if (!empty($tenant->telepon))
                                Telp: {{ $tenant->telepon }}
                            @endif
                            @if (!empty($tenant->telepon) && !empty($tenant->email))
                                &nbsp;|&nbsp;
                            @endif
                            @if (!empty($tenant->email))
                                Email: {{ $tenant->email }}
                            @endif
                        @endif
                    </div>
                </td>
                <td class="doc-classification" style="width: 28%;">
                    <span class="doc-status-badge">Arsip Keuangan Resmi</span>
                </td>
            </tr>
        </table>
    </div>
    <div class="letterhead-thin-line"></div>

    {{-- 2. JUDUL & METADATA DOKUMEN --}}
    <table class="doc-header-box" cellspacing="0" cellpadding="0">
        <tr>
            <td style="width: 58%;">
                <div class="doc-title">Laporan Rekapitulasi Bisnis &amp; Kas</div>
                <div class="doc-desc">
                    Ikhtisar pendapatan operasional, beban biaya, posisi kas, saldo perbankan, dan kinerja unit.
                </div>
            </td>
            <td style="width: 42%; border-left: 1px solid #cbd5e1;">
                <table class="meta-table" cellspacing="0" cellpadding="0">
                    <tr>
                        <td class="meta-label">No. Dokumen</td>
                        <td>: <strong>{{ $nomorDokumen }}</strong></td>
                    </tr>
                    <tr>
                        <td class="meta-label">Tanggal Laporan</td>
                        <td>: <strong>{{ $tanggalFormatted }}</strong></td>
                    </tr>
                    <tr>
                        <td class="meta-label">Unit / Cabang</td>
                        <td>: <strong>{{ $cabang_terpilih ?? 'Semua Cabang' }}</strong></td>
                    </tr>
                    <tr>
                        <td class="meta-label">Mata Uang</td>
                        <td>: Rupiah (IDR)</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- 3. IKHTISAR KEUANGAN & MUTASI OPERASIONAL (2 KOLOM) --}}
    <div class="section-heading">I. Ikhtisar Keuangan &amp; Posisi Kas</div>
    <table class="two-col-layout" cellspacing="0" cellpadding="0">
        <tr>
            {{-- Kolom Kiri: Laba Rugi & Kas --}}
            <td style="width: 49%;">
                <table class="summary-table" cellspacing="0" cellpadding="0">
                    <thead>
                        <tr>
                            <th>Komponen Keuangan</th>
                            <th class="text-right">Nilai (IDR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Laba Kotor (Omzet Operasional)</td>
                            <td class="text-right font-bold">Rp {{ number_format($totalOmzet ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Biaya Operasional</td>
                            <td class="text-right text-negative">
                                (Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }})
                            </td>
                        </tr>
                        <tr class="highlight-row">
                            <td>Profit Bersih Operasional</td>
                            <td class="text-right {{ $profit >= 0 ? 'text-positive' : 'text-negative' }}">
                                {{ $profit >= 0 ? '' : '-' }}Rp {{ number_format(abs($profit), 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Rata-rata Omzet / Transaksi</td>
                            <td class="text-right font-bold">Rp {{ number_format($rataOmzet, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="highlight-row">
                            <td>Saldo Akhir Kas Fisik</td>
                            <td class="text-right">Rp {{ number_format($totalSaldoKas ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </td>

            <td style="width: 2%;"></td>

            {{-- Kolom Kanan: Mutasi Antar-Cabang & POS --}}
            <td style="width: 49%;">
                <table class="summary-table" cellspacing="0" cellpadding="0">
                    <thead>
                        <tr>
                            <th>Mutasi Saldo &amp; Ritel (POS)</th>
                            <th class="text-right">Nilai / Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Oper Kas (Masuk / Keluar)</td>
                            <td class="text-right font-bold">
                                Rp {{ number_format($totalOperKasMasuk ?? 0, 0, ',', '.') }} /
                                Rp {{ number_format($totalOperKasKeluar ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Oper Bank (Masuk / Keluar)</td>
                            <td class="text-right font-bold">
                                Rp {{ number_format($totalOperBankMasuk ?? 0, 0, ',', '.') }} /
                                Rp {{ number_format($totalOperBankKeluar ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Penjualan POS ({{ number_format($totalPos ?? 0, 0, ',', '.') }} Struk)</td>
                            <td class="text-right font-bold">Rp {{ number_format($totalPosNominal ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td>Produk Stok Menipis</td>
                            <td class="text-right font-bold {{ $stokMenipis > 0 ? 'text-negative' : '' }}">
                                {{ number_format($stokMenipis, 0, ',', '.') }} Item
                            </td>
                        </tr>
                        <tr>
                            <td>Retur Menunggu Persetujuan</td>
                            <td class="text-right font-bold">
                                {{ number_format($returPending, 0, ',', '.') }} Dokumen
                            </td>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    {{-- 4. VOLUME TRANSAKSI --}}
    <div class="section-heading">II. Rekapitulasi Volume Aktivitas Transaksi</div>
    <table class="formal-table" cellspacing="0" cellpadding="0">
        <thead>
            <tr>
                <th class="text-center" style="width: 16.66%;">Total Transaksi</th>
                <th class="text-center" style="width: 16.66%;">Transfer</th>
                <th class="text-center" style="width: 16.66%;">Tarik Tunai</th>
                <th class="text-center" style="width: 16.66%;">Numpang TF</th>
                <th class="text-center" style="width: 16.66%;">Tambah Kas</th>
                <th class="text-center" style="width: 16.70%;">Kurang Kas</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
                <td class="font-extrabold">{{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}</td>
                <td class="font-bold">{{ number_format($totalTransfer ?? 0, 0, ',', '.') }}</td>
                <td class="font-bold">{{ number_format($totalTarikTunai ?? 0, 0, ',', '.') }}</td>
                <td class="font-bold">{{ number_format($totalNumpang ?? 0, 0, ',', '.') }}</td>
                <td class="font-bold">{{ number_format($totalPenambahanKas ?? 0, 0, ',', '.') }}</td>
                <td class="font-bold">{{ number_format($totalPenguranganKas ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- 5. REKAP PER BANK --}}
    <div class="section-heading">III. Posisi Saldo Akhir per Rekening / Channel Bank</div>
    <table class="formal-table" cellspacing="0" cellpadding="0">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 28%;">Nama Bank / Channel</th>
                <th class="text-center" style="width: 12%;">Jml Trx</th>
                <th class="text-right" style="width: 18%;">Total Debit</th>
                <th class="text-right" style="width: 18%;">Total Kredit</th>
                <th class="text-right" style="width: 18%;">Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($listBank as $index => $b)
                @php $saldoBank = (float) ($b['saldo'] ?? 0); @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ strtoupper($b['nama'] ?? '-') }}</td>
                    <td class="text-center">{{ number_format($b['total_trx'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($b['debit'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($b['kredit'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right font-extrabold {{ $saldoBank < 0 ? 'text-negative' : '' }}">
                        {{ $saldoBank >= 0 ? '' : '-' }}Rp {{ number_format(abs($saldoBank), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 12px;">
                        Tidak ada catatan mutasi perbankan pada tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($listBank->isNotEmpty())
            @php
                $sumBankSaldo = $listBank->sum('saldo');
            @endphp
            <tfoot>
                <tr>
                    <td colspan="2">TOTAL KESELURUHAN</td>
                    <td class="text-center">{{ number_format($listBank->sum('total_trx'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($listBank->sum('debit'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($listBank->sum('kredit'), 0, ',', '.') }}</td>
                    <td class="text-right {{ $sumBankSaldo < 0 ? 'text-negative' : '' }}">
                        {{ $sumBankSaldo >= 0 ? '' : '-' }}Rp {{ number_format(abs($sumBankSaldo), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- 6. REKAP PER CABANG --}}
    <div class="section-heading">IV. Rekapitulasi Kinerja per Cabang</div>
    <table class="formal-table" cellspacing="0" cellpadding="0">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 24%;">Nama Cabang</th>
                <th class="text-center" style="width: 10%;">Trx</th>
                <th class="text-right" style="width: 15%;">Omzet</th>
                <th class="text-right" style="width: 15%;">Biaya Ops</th>
                <th class="text-right" style="width: 15%;">Profit Bersih</th>
                <th class="text-right" style="width: 15%;">Saldo Kas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($listCabang as $index => $c)
                @php
                    $cProfit = (float) ($c['profit'] ?? 0);
                    $cKas = (float) ($c['saldo_kas'] ?? 0);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $c['nama'] ?? '-' }}</td>
                    <td class="text-center">{{ number_format($c['total_trx'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($c['omzet'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right text-negative">Rp {{ number_format($c['pengeluaran'] ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="text-right font-extrabold {{ $cProfit >= 0 ? 'text-positive' : 'text-negative' }}">
                        {{ $cProfit >= 0 ? '' : '-' }}Rp {{ number_format(abs($cProfit), 0, ',', '.') }}
                    </td>
                    <td class="text-right font-bold {{ $cKas < 0 ? 'text-negative' : '' }}">
                        {{ $cKas >= 0 ? '' : '-' }}Rp {{ number_format(abs($cKas), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted" style="padding: 12px;">
                        Tidak ada catatan kinerja cabang pada tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($listCabang->isNotEmpty())
            @php
                $sumCabangProfit = $listCabang->sum('profit');
            @endphp
            <tfoot>
                <tr>
                    <td colspan="2">TOTAL KESELURUHAN</td>
                    <td class="text-center">{{ number_format($listCabang->sum('total_trx'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($listCabang->sum('omzet'), 0, ',', '.') }}</td>
                    <td class="text-right text-negative">Rp
                        {{ number_format($listCabang->sum('pengeluaran'), 0, ',', '.') }}</td>
                    <td class="text-right {{ $sumCabangProfit >= 0 ? 'text-positive' : 'text-negative' }}">
                        {{ $sumCabangProfit >= 0 ? '' : '-' }}Rp
                        {{ number_format(abs($sumCabangProfit), 0, ',', '.') }}
                    </td>
                    <td class="text-right">Rp {{ number_format($listCabang->sum('saldo_kas'), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- 7. REKAP PER OPERATOR --}}
    <div class="section-heading">V. Rekapitulasi Kinerja Operator / Petugas</div>
    <table class="formal-table" cellspacing="0" cellpadding="0">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 24%;">Nama Operator</th>
                <th style="width: 18%;">Cabang</th>
                <th class="text-center" style="width: 10%;">Trx</th>
                <th class="text-right" style="width: 14%;">Laba Kotor</th>
                <th class="text-right" style="width: 14%;">Biaya Ops</th>
                <th class="text-right" style="width: 14%;">Profit Bersih</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($listUser as $index => $u)
                @php $userProfit = ($u['omzet'] ?? 0) - ($u['pengeluaran'] ?? 0); @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $u['nama'] ?? '-' }}</td>
                    <td>{{ $u['cabang'] ?? '-' }}</td>
                    <td class="text-center">{{ number_format($u['total_trx'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($u['omzet'] ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right text-negative">Rp {{ number_format($u['pengeluaran'] ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="text-right font-extrabold {{ $userProfit >= 0 ? 'text-positive' : 'text-negative' }}">
                        {{ $userProfit >= 0 ? '' : '-' }}Rp {{ number_format(abs($userProfit), 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted" style="padding: 12px;">
                        Tidak ada catatan kinerja operator pada tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($listUser->isNotEmpty())
            @php
                $sumUserOmzet = $listUser->sum('omzet');
                $sumUserBiaya = $listUser->sum('pengeluaran');
                $sumUserProfit = $sumUserOmzet - $sumUserBiaya;
            @endphp
            <tfoot>
                <tr>
                    <td colspan="3">TOTAL KESELURUHAN</td>
                    <td class="text-center">{{ number_format($listUser->sum('total_trx'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($sumUserOmzet, 0, ',', '.') }}</td>
                    <td class="text-right text-negative">Rp {{ number_format($sumUserBiaya, 0, ',', '.') }}</td>
                    <td class="text-right {{ $sumUserProfit >= 0 ? 'text-positive' : 'text-negative' }}">
                        {{ $sumUserProfit >= 0 ? '' : '-' }}Rp {{ number_format(abs($sumUserProfit), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- 8. PERNYATAAN & LEMBAR PENGESAHAN (TANDA TANGAN) --}}
    <div class="sign-section">
        <p class="declaration-text">
            Demikian laporan rekapitulasi keuangan dan operasional ini disusun dengan sebenar-benarnya berdasarkan bukti
            transaksi dan mutasi kas yang tercatat secara sah pada sistem.
        </p>
        <table class="sign-table" cellspacing="0" cellpadding="0">
            <tr>
                <td>
                    <div class="sign-role">Dibuat Oleh,</div>
                    <div class="sign-title">Admin</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">
                        {{ $namaPembuat ?? (auth()->user()->name ?? '( ........................................ )') }}
                    </div>
                    <div class="sign-date">Tanggal: {{ $tanggalFormatted }}</div>
                </td>
                <td>
                    <div class="sign-role">Diperiksa Oleh,</div>
                    <div class="sign-title">Kepala Cabang / Supervisor</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $namaPemeriksa ?? '( ........................................ )' }}
                    </div>
                    <div class="sign-date">Tanggal: ............................</div>
                </td>
                <td>
                    <div class="sign-role">Disetujui Oleh,</div>
                    <div class="sign-title">Pemilik Usaha / Pimpinan</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $namaPimpinan ?? '( ........................................ )' }}</div>
                    <div class="sign-date">Tanggal: ............................</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- 9. FOOTER RESMI --}}
    <div class="doc-footer">
        <table class="doc-footer-table" cellspacing="0" cellpadding="0">
            <tr>
                <td style="text-align: left;">
                    Dokumen ini dihasilkan secara elektronik melalui <strong>Omzetly.id</strong> &bull; Dicetak:
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y H:i') }} WIB
                </td>
                <td style="text-align: right; font-weight: 700;">
                    Halaman <span class="page-number"></span>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>
