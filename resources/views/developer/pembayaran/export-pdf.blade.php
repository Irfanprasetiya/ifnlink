<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Riwayat Pembayaran - Omzetly.id</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 15mm 14mm 15mm;
        }

        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 11px;
            padding: 0;
            color: #111827;
            line-height: 1.45;
            background-color: #ffffff;
            margin: 0;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .font-bold {
            font-weight: 700;
        }

        .font-semibold {
            font-weight: 600;
        }

        .text-muted {
            color: #4b5563;
        }

        .text-dark {
            color: #111827;
        }

        .text-primary {
            color: #2563eb;
        }

        .m-0 {
            margin: 0;
        }

        /* Header */
        .header-wrap {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: -0.5px;
            margin: 0 0 3px 0;
        }

        .report-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 3px 0;
            letter-spacing: 0.4px;
        }

        table.layout {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        table.layout td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        /* Info Bar */
        .info-bar {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 10px 16px;
            margin-bottom: 16px;
        }

        .info-label {
            font-size: 9px;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 3px;
            font-weight: 700;
        }

        /* Table Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid #e5e7eb;
        }

        table.data-table th {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 9px 10px;
            border: 1px solid #2563eb;
            text-align: left;
            letter-spacing: 0.4px;
        }

        table.data-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
            color: #111827;
            font-size: 10px;
        }

        table.data-table td:last-child {
            border-right: none;
        }

        table.data-table tr {
            page-break-inside: avoid;
        }

        table.data-table tr:nth-child(even) td {
            background-color: #f9fafb;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            text-transform: uppercase;
        }

        .badge-success {
            background: #16a34a;
            color: #ffffff;
        }

        .badge-pending {
            background: #d97706;
            color: #ffffff;
        }

        .badge-failed {
            background: #dc2626;
            color: #ffffff;
        }

        .badge-expired {
            background: #ea580c;
            color: #ffffff;
        }

        .badge-cancelled {
            background: #6b7280;
            color: #ffffff;
        }

        .badge-default {
            background: #e5e7eb;
            color: #374151;
        }

        /* Summary */
        .summary-section {
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .summary-box {
            padding: 12px 16px;
            border-radius: 6px;
            text-align: right;
        }

        .box-success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .box-total {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .box-label {
            font-size: 8.5px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .box-value {
            font-size: 16px;
            font-weight: 700;
        }

        .box-success .box-value {
            color: #15803d;
        }

        .box-total .box-value {
            color: #111827;
        }

        /* Footer */
        .footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 9.5px;
            color: #6b7280;
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    @php
        $statusFilterLabel = match (request('status')) {
            'confirmed' => 'Lunas',
            'pending' => 'Pending',
            'expired' => 'Expired',
            'failed' => 'Gagal',
            'cancelled' => 'Dibatalkan',
            default => 'Semua Status',
        };
    @endphp

    <!-- HEADER -->
    <div class="header-wrap">
        <table class="layout">
            <tr>
                <td style="width: 50%;">
                    <h1 class="brand-name">OMZETLY.ID</h1>
                    {{-- Ganti menjadi "PT Omzetly Digital Indonesia" hanya jika akta PT sudah resmi terbit --}}
                    <p class="m-0 font-bold text-dark" style="font-size: 12px;">Omzetly Digital Indonesia</p>
                    <p class="m-0 text-muted" style="margin-top: 2px; font-size: 10px;">
                        Jl. Sudimampir Lor No. 21, Kab. Indramayu, Jawa Barat
                    </p>
                    <p class="m-0 text-muted" style="font-size: 10px;">
                        Web: https://omzetly.id | Email: support@omzetly.id | WA: 0838-6609-6623
                    </p>
                </td>
                <td style="width: 50%;" class="text-right">
                    <h2 class="report-title">RIWAYAT PEMBAYARAN</h2>
                    <p class="m-0 font-bold text-primary" style="font-size: 12.5px; margin-bottom: 3px;">
                        Laporan Transaksi Langganan Tenant
                    </p>
                    <p class="m-0 text-dark" style="font-size: 10px;">
                        Dicetak pada: {{ now()->locale('id')->translatedFormat('d F Y, H:i:s') }} WIB
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <!-- INFO BAR -->
    <div class="info-bar">
        <table class="layout">
            <tr>
                <td style="width: 22%;">
                    <div class="info-label">Total Data</div>
                    <div class="font-bold text-dark" style="font-size: 14px;">{{ $pembayarans->count() }} Transaksi
                    </div>
                </td>
                <td style="width: 23%;">
                    <div class="info-label">Transaksi Lunas</div>
                    <div class="font-bold text-primary" style="font-size: 14px;">{{ $totalTransaksiSukses }} Transaksi
                    </div>
                </td>
                <td style="width: 25%;">
                    <div class="info-label">Filter Status</div>
                    <div class="font-bold text-dark" style="font-size: 12px;">{{ $statusFilterLabel }}</div>
                </td>
                <td style="width: 30%;">
                    <div class="info-label">Periode Laporan</div>
                    <div class="font-bold text-dark" style="font-size: 12px;">
                        @if (request('start_date') && request('end_date'))
                            {{ \Carbon\Carbon::parse(request('start_date'))->locale('id')->translatedFormat('d M Y') }}
                            -
                            {{ \Carbon\Carbon::parse(request('end_date'))->locale('id')->translatedFormat('d M Y') }}
                        @elseif (request('start_date'))
                            Mulai
                            {{ \Carbon\Carbon::parse(request('start_date'))->locale('id')->translatedFormat('d M Y') }}
                        @elseif (request('end_date'))
                            S/d
                            {{ \Carbon\Carbon::parse(request('end_date'))->locale('id')->translatedFormat('d M Y') }}
                        @else
                            Semua Periode
                        @endif
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- TABEL DATA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 18%;">Order ID</th>
                <th style="width: 18%;">Nama Toko</th>
                <th style="width: 11%;">Paket</th>
                <th style="width: 13%; text-align: right;">Nominal</th>
                <th style="width: 12%; text-align: center;">Metode</th>
                <th style="width: 12%; text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pembayarans as $index => $p)
                @php
                    $metodeLabel = match ($p->metode) {
                        'bank_transfer', 'echannel' => 'Transfer Bank',
                        'gopay' => 'GoPay',
                        'shopeepay' => 'ShopeePay',
                        'qris' => 'QRIS',
                        'qris_manual' => 'QRIS Manual',
                        'credit_card' => 'Kartu Kredit',
                        'midtrans' => 'Midtrans Online',
                        default => ucfirst(str_replace('_', ' ', $p->metode ?? '-')),
                    };
                @endphp
                <tr>
                    <td class="text-center font-bold">{{ $index + 1 }}</td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                    <td style="font-family: monospace; font-size: 9.5px; font-weight: 600;">
                        {{ $p->order_id ?? '-' }}
                    </td>
                    <td class="font-bold">{{ $p->tenant->nama_toko ?? 'Tenant Dihapus' }}</td>
                    <td>{{ $p->plan->nama_paket ?? '-' }}</td>
                    <td class="text-right font-bold">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $metodeLabel }}</td>
                    <td class="text-center">
                        @if (in_array($p->status, ['confirmed', 'settlement', 'capture', 'success']))
                            <span class="badge badge-success">LUNAS</span>
                        @elseif ($p->status == 'pending')
                            <span class="badge badge-pending">PENDING</span>
                        @elseif ($p->status == 'cancelled')
                            <span class="badge badge-cancelled">DIBATALKAN</span>
                        @elseif (in_array($p->status, ['failed', 'deny']))
                            <span class="badge badge-failed">GAGAL</span>
                        @elseif (in_array($p->status, ['expired', 'expire']))
                            <span class="badge badge-expired">EXPIRED</span>
                        @else
                            <span class="badge badge-default">{{ strtoupper($p->status) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada data pembayaran
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- SUMMARY -->
    <table class="layout summary-section">
        <tr>
            <td style="width: 38%;"></td>
            <td style="width: 31%; padding-right: 10px;">
                <div class="summary-box box-success">
                    <div class="box-label">Total Pembayaran Lunas</div>
                    <div class="box-value">Rp {{ number_format($totalJumlahSukses, 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="width: 31%;">
                <div class="summary-box box-total">
                    <div class="box-label">Total Nilai Keseluruhan</div>
                    <div class="box-value">Rp {{ number_format($totalJumlahSemua, 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p style="margin: 0; font-weight: 700; color: #111827; font-size: 10.5px;">
            Dokumen laporan ini dihasilkan secara otomatis oleh sistem Omzetly.id.
        </p>
        <p style="margin: 4px 0 0 0; color: #4b5563;">
            &copy; {{ date('Y') }} Omzetly.id. Seluruh hak cipta dilindungi.
        </p>
    </div>

</body>

</html>
