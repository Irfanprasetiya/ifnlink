<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $pembayaran->order_id ?? 'INV-' . str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 12px;
            padding: 36px 40px;
            color: #111827;
            line-height: 1.5;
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

        /* Header */
        .header-wrap {
            border-bottom: 2px solid #2563eb;
            padding-bottom: 18px;
            margin-bottom: 26px;
        }

        .brand-name {
            font-size: 24px;
            font-weight: 700;
            color: #2563eb;
            letter-spacing: -0.5px;
            margin: 0 0 4px 0;
        }

        .invoice-title {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 4px 0;
            letter-spacing: 0.5px;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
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

        /* Section Info */
        .info-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 16px;
        }

        .section-label {
            font-size: 10px;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        /* Tabel Item */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 26px;
            margin-bottom: 18px;
            border: 1px solid #e5e7eb;
        }

        table.items th {
            background-color: #2563eb;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 11px 14px;
            border: 1px solid #2563eb;
            text-align: left;
        }

        table.items td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
            color: #111827;
        }

        table.items td:last-child {
            border-right: none;
        }

        table.items .total-row td {
            border: none;
            padding-top: 8px;
            padding-bottom: 4px;
        }

        /* Payment Details Box */
        .payment-meta {
            margin-top: 26px;
            border-top: 1.5px dashed #cbd5e1;
            padding-top: 18px;
        }

        .payment-meta table td {
            padding: 4px 0;
            font-size: 11.5px;
            color: #374151;
        }

        /* Footer */
        .footer {
            margin-top: 44px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 10.5px;
            color: #6b7280;
        }
    </style>
</head>

<body>
    @php
        $plan =
            $pembayaran->plan ??
            (($pembayaran->plan_id ? \App\Models\Plan::find($pembayaran->plan_id) : null) ?? $tenant->plan);

        $durasiHari = (int) ($plan->durasi_hari ?? 30);

        $isPaid = in_array($pembayaran->status, ['confirmed', 'success', 'settlement', 'lunas']);
        $isFailed = in_array($pembayaran->status, [
            'expired',
            'expire',
            'cancelled',
            'cancel',
            'rejected',
            'failed',
            'deny',
        ]);

        $statusClass = $isPaid ? 'badge-success' : ($isFailed ? 'badge-failed' : 'badge-pending');
        $statusLabel = $isPaid ? 'LUNAS' : ($isFailed ? 'DIBATALKAN' : 'MENUNGGU PEMBAYARAN');

        $tanggalTerbit = \Carbon\Carbon::parse($pembayaran->created_at)->locale('id')->translatedFormat('d F Y');

        $waktuLunas = $pembayaran->tanggal_konfirmasi ?? ($pembayaran->tanggal_bayar ?? $pembayaran->created_at);
        $waktuSistemFormatted = \Carbon\Carbon::parse($waktuLunas)->locale('id')->translatedFormat('d M Y, H:i:s');

        $metodeLabel = match ($pembayaran->metode) {
            'bank_transfer', 'echannel' => 'Transfer Bank (Virtual Account)',
            'gopay' => 'GoPay',
            'shopeepay' => 'ShopeePay',
            'qris' => 'QRIS',
            'qris_manual' => 'QRIS Manual',
            'credit_card' => 'Kartu Kredit / Debit',
            'cstore' => 'Gerai Retail',
            'midtrans' => 'Pembayaran Online (Midtrans)',
            default => strtoupper(str_replace('_', ' ', $pembayaran->metode ?? 'Midtrans')),
        };
    @endphp

    <!-- HEADER -->
    <div class="header-wrap">
        <table class="layout">
            <tr>
                <td style="width: 52%;">
                    <h1 class="brand-name">OMZETLY.ID</h1>
                    {{-- Ganti menjadi "PT Omzetly Digital Indonesia" hanya jika akta PT sudah resmi terbit --}}
                    <p class="m-0 font-bold text-dark" style="font-size: 13px;">Omzetly Digital Indonesia</p>
                    <p class="m-0 text-muted" style="margin-top: 4px; font-size: 11px;">
                        Jl. Sudimampir Lor No. 21, Kab. Indramayu, Jawa Barat
                    </p>
                    <p class="m-0 text-muted" style="font-size: 11px;">
                        Web: https://omzetly.id | Email: support@omzetly.id
                    </p>
                    <p class="m-0 text-muted" style="font-size: 11px;">
                        WhatsApp Support: 0838-6609-6623
                    </p>
                </td>
                <td style="width: 48%;" class="text-right">
                    <h2 class="invoice-title">INVOICE</h2>
                    <p class="m-0 font-bold text-primary" style="font-size: 13.5px; margin-bottom: 4px;">
                        #{{ $pembayaran->order_id ?? 'INV-' . str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT) }}
                    </p>
                    <p class="m-0 text-dark" style="font-size: 11.5px; margin-bottom: 12px;">
                        Tanggal Terbit: {{ $tanggalTerbit }}
                    </p>

                    <span class="badge {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <!-- BOX INFO -->
    <table class="layout">
        <tr>
            <!-- Kepada -->
            <td style="width: 48%;">
                <div class="info-box">
                    <div class="section-label">Ditagihkan Kepada:</div>
                    <p class="m-0 font-bold text-dark" style="font-size: 15px;">{{ $tenant->nama_toko }}</p>
                    <p class="m-0 font-semibold" style="margin-top: 4px;">Pemilik: {{ $tenant->nama_pemilik }}</p>
                    <p class="m-0 text-muted" style="margin-top: 4px;">Email: {{ $tenant->email ?? '-' }}</p>
                    <p class="m-0 text-muted">No. HP: {{ $tenant->no_hp ?? '-' }}</p>
                </div>
            </td>

            <td style="width: 4%;"></td>

            <!-- Ringkasan -->
            <td style="width: 48%;">
                <div class="info-box" style="background: #ffffff; border: 1px solid #bfdbfe;">
                    <div class="section-label">Ringkasan Tagihan:</div>
                    <table class="layout" style="margin-top: 6px;">
                        <tr>
                            <td style="padding-bottom: 6px; color: #4b5563; font-size: 11.5px;">Paket Langganan</td>
                            <td class="text-right font-bold" style="font-size: 11.5px; color: #111827;">
                                {{ $plan->nama_paket ?? '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-bottom: 6px; color: #4b5563; font-size: 11.5px;">Masa Berlaku</td>
                            <td class="text-right font-bold" style="font-size: 11.5px; color: #111827;">
                                {{ $durasiHari }} Hari
                            </td>
                        </tr>
                        <tr>
                            <td
                                style="padding-top: 8px; border-top: 1px solid #bfdbfe; color: #4b5563; font-weight: 700;">
                                Total Pembayaran
                            </td>
                            <td class="text-right font-bold text-primary"
                                style="padding-top: 8px; border-top: 1px solid #bfdbfe; font-size: 15px;">
                                Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <!-- TABEL ITEM RINCIAN -->
    <table class="items">
        <thead>
            <tr>
                <th style="width: 7%; text-align: center;">No</th>
                <th style="width: 48%;">Deskripsi Layanan</th>
                <th style="width: 15%; text-align: center;">Durasi</th>
                <th style="width: 30%; text-align: right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="font-bold text-center text-dark">1</td>
                <td>
                    <span class="font-bold text-dark" style="font-size: 13px;">Sistem Manajemen Agen
                        Omzetly.id</span><br>
                    <span style="font-size: 11.5px; color: #4b5563; margin-top: 4px; display: inline-block;">
                        Berlangganan Paket {{ $plan->nama_paket ?? '-' }} ({{ $durasiHari }} Hari Aktif)
                    </span>
                </td>
                <td class="text-center font-semibold text-dark">1 Paket</td>
                <td class="text-right font-bold text-dark">
                    Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td colspan="4"
                    style="border-top: 1px solid #e5e7eb; border-bottom: none; border-left: none; border-right: none; padding: 6px;">
                </td>
            </tr>

            <tr class="total-row">
                <td colspan="2" style="border: none;"></td>
                <td class="text-right text-muted font-semibold" style="padding-right: 14px;">Subtotal</td>
                <td class="text-right font-bold text-dark">
                    Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                </td>
            </tr>
            <tr class="total-row">
                <td colspan="2" style="border: none;"></td>
                <td class="text-right text-muted font-semibold" style="padding-right: 14px;">PPN (Non-PKP)</td>
                <td class="text-right font-bold text-dark">Rp 0</td>
            </tr>
            <tr class="total-row">
                <td colspan="2" style="border: none;"></td>
                <td class="text-right font-bold text-dark" style="font-size: 13px; padding-top: 10px;">TOTAL BAYAR</td>
                <td class="text-right font-bold text-primary" style="font-size: 16px; padding-top: 10px;">
                    Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- INFO PAYMENT GATEWAY -->
    <div class="payment-meta">
        <h3 class="m-0"
            style="font-size: 12px; font-weight: 700; margin-bottom: 12px; color: #111827; text-transform: uppercase;">
            Detail Transaksi Pembayaran
        </h3>
        <table class="layout">
            <tr>
                <td style="width: 52%;">
                    <table class="layout">
                        <tr>
                            <td style="width: 130px; font-weight: 600; color: #111827;">Payment Gateway</td>
                            <td class="text-muted">: Midtrans</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; color: #111827;">Metode Bayar</td>
                            <td class="text-muted font-semibold">: {{ $metodeLabel }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 600; color: #111827;">
                                {{ $isPaid ? 'Waktu Lunas' : 'Waktu Transaksi' }}</td>
                            <td class="text-muted">: {{ $waktuSistemFormatted }} WIB</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 48%;">
                    <table class="layout">
                        @if ($pembayaran->order_id)
                            <tr>
                                <td style="width: 95px; font-weight: 600; color: #111827;">Order ID</td>
                                <td class="text-muted"
                                    style="font-family: monospace; font-size: 12px; font-weight: 600;">
                                    : {{ $pembayaran->order_id }}
                                </td>
                            </tr>
                        @endif
                        @if ($pembayaran->transaction_id)
                            <tr>
                                <td style="font-weight: 600; color: #111827;">Transaction ID</td>
                                <td class="text-muted"
                                    style="font-family: monospace; font-size: 12px; font-weight: 600;">
                                    : {{ $pembayaran->transaction_id }}
                                </td>
                            </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>

        <p style="font-size: 10.5px; color: #4b5563; margin-top: 14px; font-style: italic;">
            Pembayaran diproses secara otomatis dan terenkripsi melalui PT Midtrans selaku penyedia gerbang pembayaran
            resmi.
        </p>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p style="margin: 0; font-weight: 700; color: #111827; font-size: 12px;">Terima kasih telah menggunakan
            Omzetly.id.</p>
        <p style="margin: 4px 0 0 0; color: #4b5563;">
            Dokumen ini merupakan bukti pembayaran elektronik yang sah dan diterbitkan otomatis oleh sistem tanpa
            memerlukan tanda tangan fisik.
        </p>
        <p style="margin: 10px 0 0 0; font-weight: 600;">&copy; {{ date('Y') }} Omzetly.id. Seluruh hak cipta
            dilindungi.</p>
    </div>

</body>

</html>
