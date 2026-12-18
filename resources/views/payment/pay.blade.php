<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - {{ $plan->nama_paket }} | Omzetly.id</title>
    <link rel="icon" href="{{ asset('assets/images/omzetly.png') }}" type="image/png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'system-ui']
                    }
                }
            }
        }
    </script>

    <script
        src="{{ config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>

<body
    class="bg-slate-100 min-h-full flex items-center justify-center p-4 antialiased selection:bg-blue-600 selection:text-white">

    <div class="max-w-md w-full bg-white rounded-2xl sm:rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">

        {{-- Logo & Header --}}
        <div class="text-center mb-5">
            <div
                class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-blue-50 border border-blue-100 mb-3">
                <img class="w-12 h-12 object-contain" src="{{ asset('assets/images/logo/favicon.png') }}"
                    alt="logo">
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Selesaikan Pembayaran</h1>
            <p class="text-xs text-slate-500 mt-1">Lanjutkan transaksi untuk mengaktifkan langganan Anda.</p>
        </div>

        <div>
            {{-- Info Toko / Tenant --}}
            <div class="bg-blue-50/70 border border-blue-100 rounded-2xl p-4 mb-3.5 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div class="overflow-hidden">
                    <span class="text-[10px] uppercase tracking-wider font-bold text-blue-600 block">Toko</span>
                    <span
                        class="font-extrabold text-slate-900 text-sm sm:text-base tracking-tight truncate block">{{ $tenant->nama_toko }}</span>
                </div>
            </div>

            {{-- Info Paket & Total Harga --}}
            <div class="bg-slate-50 border border-slate-200/90 rounded-2xl p-4 sm:p-5 mb-6 space-y-3">
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Paket Langganan</span>
                    <span
                        class="font-extrabold text-blue-800 text-sm bg-blue-100/70 px-3 py-1 rounded-xl border border-blue-200/70">
                        {{ $plan->nama_paket }}
                    </span>
                </div>
                <div class="flex justify-between items-center border-t border-slate-200 pt-3 gap-2">
                    <span class="text-slate-500 font-medium text-xs uppercase tracking-wider">Total Bayar</span>
                    <span class="text-xl sm:text-2xl font-extrabold text-blue-600 tabular-nums">
                        Rp {{ number_format($plan->harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Tombol Bayar --}}
            <button type="button" onclick="payNow()" id="pay-button"
                class="w-full bg-blue-600 hover:bg-blue-700 transition-colors py-3.5 rounded-xl text-white font-semibold text-sm flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                <span>Bayar Sekarang</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>

            <p class="text-center text-xs text-slate-400 mt-5 font-medium">
                Pembayaran terenkripsi &amp; aman oleh <strong class="text-slate-600">Midtrans</strong>
            </p>
        </div>
    </div>

    <script>
        const SNAP_TOKEN = @json($snapToken ?? '');
        const DEFAULT_ORDER_ID = @json($orderId ?? '');
        const PAYMENT_FINISH_URL = @json(route('payment.finish'));
        const PAY_BTN_DEFAULT_HTML = `
            <span>Bayar Sekarang</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        `;

        function resetPayButton() {
            const button = document.getElementById('pay-button');
            if (!button) return;
            button.disabled = false;
            button.innerHTML = PAY_BTN_DEFAULT_HTML;
        }

        function payNow() {
            const button = document.getElementById('pay-button');
            if (!button || button.disabled) return;
            if (!window.snap || !SNAP_TOKEN) {
                alert('Token pembayaran belum tersedia. Silakan muat ulang halaman.');
                return;
            }

            button.disabled = true;
            button.innerHTML = `
                <svg class="animate-spin h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Memproses Pembayaran...
            `;

            window.snap.pay(SNAP_TOKEN, {
                onSuccess: function(result) {
                    const params = new URLSearchParams({
                        order_id: result.order_id || DEFAULT_ORDER_ID,
                        transaction_id: result.transaction_id || result.order_id || DEFAULT_ORDER_ID,
                        transaction_status: result.transaction_status || 'settlement',
                        payment_type: result.payment_type || '',
                    });

                    window.location.href = PAYMENT_FINISH_URL + '?' + params.toString();
                },
                onPending: function(result) {
                    alert('Pembayaran Anda sedang diproses. Kami akan mengupdate status secara otomatis.');

                    const params = new URLSearchParams({
                        order_id: result.order_id || DEFAULT_ORDER_ID,
                        transaction_id: result.transaction_id || result.order_id || DEFAULT_ORDER_ID,
                        transaction_status: 'pending',
                        payment_type: result.payment_type || '',
                    });

                    window.location.href = PAYMENT_FINISH_URL + '?' + params.toString();
                },
                onError: function(result) {
                    alert('Pembayaran gagal: ' + (result.status_message || 'Silakan coba lagi.'));
                    resetPayButton();
                },
                onClose: function() {
                    resetPayButton();
                }
            });
        }

        window.addEventListener('pageshow', resetPayButton);
    </script>

</body>

</html>
