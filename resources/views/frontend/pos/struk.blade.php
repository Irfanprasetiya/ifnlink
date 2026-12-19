<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $penjualan->kode_transaksi ?? 'TRX-' . $penjualan->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: 58mm auto;
            margin: 0;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            html,
            body {
                width: 58mm;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                color: #000000 !important;
            }

            .struk-container {
                width: 58mm !important;
                max-width: 58mm !important;
                margin: 0 !important;
                padding: 3mm 2.5mm !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4 antialiased text-slate-900">
    <div
        class="struk-container bg-white rounded-2xl shadow-sm border border-slate-300 max-w-xs w-full p-5 font-mono text-xs">

        {{-- Header Toko --}}
        <div class="text-center mb-3">
            <h1 class="font-bold text-base uppercase tracking-tight leading-snug">
                {{ $penjualan->tenant->nama_toko ?? 'OMZETLY.ID' }}
            </h1>
            @if (!empty($penjualan->cabang?->nama_cabang))
                <p class="text-[11px] font-semibold mt-0.5">{{ $penjualan->cabang->nama_cabang }}</p>
            @endif
            @if (!empty($penjualan->cabang?->alamat))
                <p class="text-[10px] text-slate-600 leading-tight mt-0.5">{{ $penjualan->cabang->alamat }}</p>
            @endif
            <p class="text-[11px] text-slate-600 mt-1 tabular-nums">
                {{ $penjualan->created_at?->format('d/m/Y H:i') }}
            </p>
        </div>

        <div class="border-t border-dashed border-slate-400 my-2.5"></div>

        {{-- Info Transaksi --}}
        <div class="space-y-1 text-[11px] mb-3">
            <div class="flex justify-between gap-2">
                <span class="text-slate-600">No. Struk</span>
                <span class="font-bold text-right tabular-nums">
                    {{ $penjualan->kode_transaksi ?? 'TRX-' . $penjualan->id }}
                </span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-slate-600">Kasir</span>
                <span class="font-semibold text-right">{{ $penjualan->user->name ?? '-' }}</span>
            </div>
        </div>

        <div class="border-t border-dashed border-slate-400 my-2.5"></div>

        {{-- Daftar Item --}}
        <div class="space-y-2.5 mb-3">
            @foreach ($penjualan->details as $d)
                <div>
                    <div class="flex justify-between items-start gap-2 text-[11px]">
                        <div class="min-w-0 flex-1">
                            <p class="font-bold leading-snug break-words">
                                {{ $d->voucher->nama_produk ?? ($d->nama_produk ?? 'Produk') }}
                            </p>
                            <p class="text-slate-600 tabular-nums">
                                {{ $d->qty }} x Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="font-bold shrink-0 tabular-nums">
                            Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    @if (($d->diskon ?? 0) > 0)
                        <div class="flex justify-between text-[11px] text-rose-600 mt-0.5 pl-2 tabular-nums">
                            <span>Diskon Item</span>
                            <span>-Rp {{ number_format($d->diskon, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold mt-0.5 pl-2 tabular-nums">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($d->total_setelah_diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="border-t border-dashed border-slate-400 my-2.5"></div>

        {{-- Ringkasan Pembayaran --}}
        <div class="space-y-1 text-xs mb-3 tabular-nums">
            <div class="flex justify-between">
                <span class="text-slate-600">Subtotal</span>
                <span>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</span>
            </div>

            @if (($penjualan->diskon ?? 0) > 0)
                <div class="flex justify-between text-rose-600">
                    <span>Total Diskon</span>
                    <span>-Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</span>
                </div>
            @endif

            <div class="flex justify-between font-bold text-sm border-t border-dashed border-slate-400 pt-1.5 mt-1.5">
                <span>GRAND TOTAL</span>
                <span>Rp {{ number_format($penjualan->total_setelah_diskon, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between pt-0.5">
                <span class="text-slate-600">Bayar</span>
                <span>Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between font-bold">
                <span>Kembalian</span>
                <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="border-t border-dashed border-slate-400 my-2.5"></div>

        {{-- Footer --}}
        <div class="text-center text-[11px] space-y-0.5">
            <p class="font-bold">Terima Kasih!</p>
            <p class="text-slate-600 leading-tight">Barang yang sudah dibeli tidak dapat dikembalikan</p>
        </div>

        {{-- Status & Tombol Aksi --}}
        <div class="no-print mt-5 pt-4 border-t border-slate-200 font-sans space-y-2">
            <div id="print-status" class="hidden px-3 py-2 rounded-lg text-xs font-medium text-center border"></div>

            {{-- 1. Print Langsung Browser (Thermal 58mm / PDF / Print Service) --}}
            <button type="button" onclick="window.print()"
                class="w-full bg-[#1d62fb] hover:bg-blue-700 text-white font-bold py-2.5 px-3 rounded-xl text-xs transition-colors">
                Cetak Struk (58mm)
            </button>

            {{-- 2. Web Bluetooth (Langsung ke Printer Thermal Bluetooth via Chrome HTTPS) --}}
            <div id="web-bt-wrapper" class="space-y-2">
                <button type="button" onclick="connectBluetooth()" id="btn-bluetooth"
                    class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-3 rounded-xl text-xs flex items-center justify-center gap-2 transition-colors">
                    <svg id="bt-spinner" class="hidden animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                        </path>
                    </svg>
                    <span id="bt-text">Hubungkan Printer Bluetooth</span>
                </button>

                <button type="button" onclick="printBluetooth()" id="btn-print-bt" disabled
                    class="hidden w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-3 rounded-xl text-xs disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    Cetak via Bluetooth
                </button>
            </div>

            {{-- 3. Web Serial (Printer USB / Bluetooth COM Port di Laptop/PC) --}}
            <button type="button" onclick="printSerial()" id="btn-serial"
                class="hidden w-full bg-white hover:bg-slate-50 text-slate-800 font-bold py-2.5 px-3 rounded-xl text-xs border border-slate-300 transition-colors">
                Cetak via USB / Serial (PC)
            </button>

            <a href="{{ route('pos.index') }}"
                class="block w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold py-2.5 px-3 rounded-xl text-xs text-center border border-slate-300 transition-colors">
                Kembali ke POS
            </a>
        </div>
    </div>

    @php
        $strukPayload = [
            'nama_toko' => strtoupper($penjualan->tenant->nama_toko ?? 'OMZETLY.ID'),
            'cabang' => $penjualan->cabang->nama_cabang ?? '',
            'tanggal' => $penjualan->created_at?->format('d/m/Y H:i') ?? '',
            'kode' => $penjualan->kode_transaksi ?? 'TRX-' . $penjualan->id,
            'kasir' => $penjualan->user->name ?? '-',
            'items' => $penjualan->details
                ->map(
                    fn($d) => [
                        'nama' => $d->voucher->nama_produk ?? ($d->nama_produk ?? 'Produk'),
                        'qty' => (int) $d->qty,
                        'harga' => number_format($d->harga_satuan, 0, ',', '.'),
                        'subtotal' => number_format($d->subtotal, 0, ',', '.'),
                        'diskon_raw' => (float) ($d->diskon ?? 0),
                        'diskon' => number_format($d->diskon ?? 0, 0, ',', '.'),
                        'setelah_diskon' => number_format($d->total_setelah_diskon ?? $d->subtotal, 0, ',', '.'),
                    ],
                )
                ->values(),
            'total_harga' => number_format($penjualan->total_harga, 0, ',', '.'),
            'diskon_raw' => (float) ($penjualan->diskon ?? 0),
            'diskon' => number_format($penjualan->diskon ?? 0, 0, ',', '.'),
            'grand_total' => number_format($penjualan->total_setelah_diskon, 0, ',', '.'),
            'bayar' => number_format($penjualan->bayar, 0, ',', '.'),
            'kembalian' => number_format($penjualan->kembalian, 0, ',', '.'),
        ];
    @endphp

    <script>
        const STRUK_DATA = @json($strukPayload);
        const LINE_WIDTH = 32;
        const printerServices = [
            '000018f0-0000-1000-8000-00805f9b34fb',
            '0000ff00-0000-1000-8000-00805f9b34fb',
            '49535343-fe7d-4ae5-8fa9-9fafd205e455',
            'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
        ];
        const BT_STORAGE_KEY = 'omzetly_bt_printer_id';

        let bluetoothDevice = null;
        let bluetoothCharacteristic = null;

        document.addEventListener('DOMContentLoaded', () => {
            if (!window.isSecureContext || !navigator.bluetooth) {
                const btWrap = document.getElementById('web-bt-wrapper');
                if (btWrap) btWrap.classList.add('hidden');
            } else {
                autoReconnectBluetooth();
            }

            if ('serial' in navigator) {
                const serialBtn = document.getElementById('btn-serial');
                if (serialBtn) serialBtn.classList.remove('hidden');
            }
        });

        function setStatus(message, type = 'info') {
            const box = document.getElementById('print-status');
            const styles = {
                info: 'bg-blue-50 text-blue-700 border-blue-200',
                success: 'bg-emerald-50 text-emerald-700 border-emerald-200',
                error: 'bg-rose-50 text-rose-700 border-rose-200',
            };
            box.className =
                `px-3 py-2 rounded-lg text-xs font-medium text-center border ${styles[type] || styles.info}`;
            box.textContent = message;
            box.classList.remove('hidden');
        }

        function formatRow(left, right, width = LINE_WIDTH) {
            const l = String(left);
            const r = String(right);
            const space = width - l.length - r.length;
            if (space >= 1) {
                return l + ' '.repeat(space) + r + '\n';
            }
            return l + '\n' + ' '.repeat(Math.max(0, width - r.length)) + r + '\n';
        }

        function buildEscPosBytes() {
            const encoder = new TextEncoder();
            const divider = '-'.repeat(LINE_WIDTH) + '\n';
            const chunks = [];
            const push = (arr) => chunks.push(arr instanceof Uint8Array ? arr : encoder.encode(arr));

            push(new Uint8Array([0x1B, 0x40]));
            push(new Uint8Array([0x1B, 0x61, 0x01]));
            push(new Uint8Array([0x1B, 0x45, 0x01]));
            push(new Uint8Array([0x1D, 0x21, 0x01]));
            push(STRUK_DATA.nama_toko + '\n');
            push(new Uint8Array([0x1D, 0x21, 0x00]));
            push(new Uint8Array([0x1B, 0x45, 0x00]));

            if (STRUK_DATA.cabang) push(STRUK_DATA.cabang + '\n');
            push(STRUK_DATA.tanggal + '\n');

            push(new Uint8Array([0x1B, 0x61, 0x00]));
            push(divider);
            push(formatRow('No:', STRUK_DATA.kode));
            push(formatRow('Kasir:', STRUK_DATA.kasir));
            push(divider);

            for (const item of STRUK_DATA.items) {
                push(item.nama + '\n');
                push(formatRow(`${item.qty} x ${item.harga}`, `Rp ${item.subtotal}`));
                if (item.diskon_raw > 0) {
                    push(formatRow('  Diskon Item', `-Rp ${item.diskon}`));
                    push(formatRow('  Subtotal', `Rp ${item.setelah_diskon}`));
                }
            }
            push(divider);

            push(formatRow('Subtotal', `Rp ${STRUK_DATA.total_harga}`));
            if (STRUK_DATA.diskon_raw > 0) {
                push(formatRow('Total Diskon', `-Rp ${STRUK_DATA.diskon}`));
            }

            push(new Uint8Array([0x1B, 0x45, 0x01]));
            push(formatRow('TOTAL', `Rp ${STRUK_DATA.grand_total}`));
            push(new Uint8Array([0x1B, 0x45, 0x00]));

            push(formatRow('Bayar', `Rp ${STRUK_DATA.bayar}`));
            push(formatRow('Kembalian', `Rp ${STRUK_DATA.kembalian}`));
            push(divider);

            push(new Uint8Array([0x1B, 0x61, 0x01]));
            push(new Uint8Array([0x1B, 0x45, 0x01]));
            push('Terima Kasih!\n');
            push(new Uint8Array([0x1B, 0x45, 0x00]));
            push('Barang yang sudah dibeli\ntidak dapat dikembalikan\n');

            push(new Uint8Array([0x1B, 0x64, 0x04]));
            push(new Uint8Array([0x1D, 0x56, 0x42, 0x00]));

            const totalLen = chunks.reduce((sum, c) => sum + c.length, 0);
            const result = new Uint8Array(totalLen);
            let offset = 0;
            for (const c of chunks) {
                result.set(c, offset);
                offset += c.length;
            }
            return result;
        }

        async function setupBluetoothCharacteristic(device) {
            const server = await device.gatt.connect();
            bluetoothCharacteristic = null;

            for (const uuid of printerServices) {
                try {
                    const service = await server.getPrimaryService(uuid);
                    const chars = await service.getCharacteristics();
                    const writable = chars.find(c => c.properties.write || c.properties.writeWithoutResponse);
                    if (writable) {
                        bluetoothCharacteristic = writable;
                        break;
                    }
                } catch (_) {
                    // Lanjut cek UUID berikutnya
                }
            }

            if (!bluetoothCharacteristic) {
                const services = await server.getPrimaryServices();
                for (const service of services) {
                    const chars = await service.getCharacteristics();
                    const writable = chars.find(c => c.properties.write || c.properties.writeWithoutResponse);
                    if (writable) {
                        bluetoothCharacteristic = writable;
                        break;
                    }
                }
            }

            if (!bluetoothCharacteristic) {
                throw new Error('Characteristic cetak tidak ditemukan pada printer ini.');
            }

            bluetoothDevice = device;
            const text = document.getElementById('bt-text');
            const btnPrint = document.getElementById('btn-print-bt');

            if (text) text.textContent = `Terhubung: ${device.name || 'Printer'}`;
            if (btnPrint) {
                btnPrint.classList.remove('hidden');
                btnPrint.disabled = false;
            }
            setStatus(`Siap cetak ke ${device.name || 'Printer Bluetooth'}.`, 'success');

            device.addEventListener('gattserverdisconnected', () => {
                bluetoothCharacteristic = null;
                if (btnPrint) btnPrint.disabled = true;
                if (text) text.textContent = 'Hubungkan Printer Bluetooth';
                setStatus('Koneksi printer Bluetooth terputus.', 'error');
            });
        }

        // Otomatis sambung ulang ke printer yang pernah dihubungkan
        async function autoReconnectBluetooth() {
            if (!navigator.bluetooth || !navigator.bluetooth.getDevices) return;
            const savedId = localStorage.getItem(BT_STORAGE_KEY);
            if (!savedId) return;

            try {
                const devices = await navigator.bluetooth.getDevices();
                const savedDevice = devices.find(d => d.id === savedId);
                if (savedDevice) {
                    setStatus('Menyambung ulang ke printer terakhir...', 'info');
                    await setupBluetoothCharacteristic(savedDevice);
                }
            } catch (err) {
                console.warn('Auto-reconnect gagal:', err);
            }
        }

        // Opsi Bluetooth Langsung (Web Bluetooth API)
        async function connectBluetooth() {
            const btn = document.getElementById('btn-bluetooth');
            const spinner = document.getElementById('bt-spinner');
            const text = document.getElementById('bt-text');

            if (!navigator.bluetooth) {
                setStatus('Browser tidak mendukung Web Bluetooth. Gunakan Chrome/Edge terbaru.', 'error');
                return;
            }

            try {
                btn.disabled = true;
                spinner.classList.remove('hidden');
                text.textContent = 'Mencari printer...';
                setStatus('Pilih printer Bluetooth kamu pada popup browser.', 'info');

                const device = await navigator.bluetooth.requestDevice({
                    acceptAllDevices: true,
                    optionalServices: printerServices
                });

                text.textContent = 'Menghubungkan...';
                localStorage.setItem(BT_STORAGE_KEY, device.id);
                await setupBluetoothCharacteristic(device);
            } catch (err) {
                console.error(err);
                text.textContent = 'Hubungkan Printer Bluetooth';
                if (err.name === 'NotFoundError') {
                    setStatus('Pemilihan printer dibatalkan.', 'info');
                } else {
                    setStatus(`Gagal terhubung: ${err.message}`, 'error');
                }
            } finally {
                btn.disabled = false;
                spinner.classList.add('hidden');
            }
        }

        async function printBluetooth() {
            if (!bluetoothCharacteristic) {
                setStatus('Printer belum terhubung. Klik "Hubungkan Printer Bluetooth" dulu.', 'error');
                return;
            }

            try {
                const data = buildEscPosBytes();
                const chunkSize = 100;

                setStatus('Mencetak struk via Bluetooth...', 'info');
                for (let i = 0; i < data.length; i += chunkSize) {
                    const chunk = data.slice(i, i + chunkSize);
                    if (bluetoothCharacteristic.properties.writeWithoutResponse) {
                        await bluetoothCharacteristic.writeValueWithoutResponse(chunk);
                    } else {
                        await bluetoothCharacteristic.writeValue(chunk);
                    }
                    await new Promise(r => setTimeout(r, 30));
                }

                setStatus('Struk berhasil dicetak via Bluetooth!', 'success');
            } catch (err) {
                console.error(err);
                setStatus(`Gagal mencetak: ${err.message}`, 'error');
            }
        }

        // Opsi Web Serial (USB / Bluetooth COM Port di PC/Laptop)
        async function printSerial() {
            if (!('serial' in navigator)) {
                setStatus('Browser tidak mendukung Web Serial.', 'error');
                return;
            }

            try {
                setStatus('Pilih port serial printer...', 'info');
                const port = await navigator.serial.requestPort();
                await port.open({
                    baudRate: 9600
                });

                const writer = port.writable.getWriter();
                const data = buildEscPosBytes();
                await writer.write(data);
                writer.releaseLock();
                await port.close();

                setStatus('Struk berhasil dicetak via USB/Serial!', 'success');
            } catch (err) {
                console.error(err);
                if (err.name === 'NotFoundError') {
                    setStatus('Pemilihan port dibatalkan.', 'info');
                } else {
                    setStatus(`Gagal cetak serial: ${err.message}`, 'error');
                }
            }
        }
    </script>
</body>

</html>
