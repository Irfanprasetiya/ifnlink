@if (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'admin'], true))
    <script>
        window.__omzetlyGuideConfig = {
            userId: @json(auth()->id()),
            trxPath: @json(rtrim(parse_url(route('trx-bank.index'), PHP_URL_PATH) ?? '/trx-bank', '/')),
            sidebarSteps: [{
                    group: 'Akun & Saldo',
                    title: 'Data Master Cabang',
                    desc: 'Tambahkan atau perbarui nama serta lokasi cabang konter/agen Anda untuk memisahkan kas, stok, dan laporan harian.',
                    url: @json(route('data_master.cabang.index')),
                    path: @json(rtrim(parse_url(route('data_master.cabang.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Akun & Saldo',
                    title: 'Setting Kelola Akun',
                    desc: 'Atur akun admin serta buat akun login kasir/operator per cabang agar setiap transaksi tercatat sesuai petugas shift.',
                    url: @json(route('users.index')),
                    path: @json(rtrim(parse_url(route('users.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Akun & Saldo',
                    title: 'Data Master Daftar Bank',
                    desc: 'Daftarkan akun Kas (uang laci) serta semua rekening bank, EDC, dan e-wallet yang dipakai untuk transfer maupun tarik tunai.',
                    url: @json(route('data_master.daftar_bank.index')),
                    path: @json(rtrim(parse_url(route('data_master.daftar_bank.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Akun & Saldo',
                    title: 'Data Master Akun Pengeluaran',
                    desc: 'Buat pos kategori biaya operasional konter (listrik, internet, kertas struk, gaji) agar arus kas keluar tercatat rapi.',
                    url: @json(route('data_master.akun_pengeluaran.index')),
                    path: @json(rtrim(parse_url(route('data_master.akun_pengeluaran.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Akun & Saldo',
                    title: 'Saldo Awal',
                    desc: 'Masukkan nominal modal awal pada Kas Laci dan masing-masing Rekening Bank sebelum transaksi dimulai agar hitungan setoran akurat.',
                    url: @json(route('saldo.index')),
                    path: @json(rtrim(parse_url(route('saldo.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Akun & Saldo',
                    title: 'Transaksi Saldo',
                    desc: 'Kelola suntik modal, pengeluaran operasional, dan oper saldo antar akun/cabang. Klik "Buka Menu Ini" untuk melihat panduan tiap tombolnya.',
                    url: @json(route('trx-bank.index')),
                    path: @json(rtrim(parse_url(route('trx-bank.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Setting POS',
                    title: 'Data Master Kategori',
                    desc: 'Kelompokkan barang dagangan konter (Voucher Data, Kartu Perdana, Pulsa, Aksesoris) agar pencarian di kasir POS cepat.',
                    url: @json(route('data_master.kategoris.index')),
                    path: @json(rtrim(parse_url(route('data_master.kategoris.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Setting POS',
                    title: 'Data Master Produk',
                    desc: 'Input daftar produk konter/POS beserta kategori, harga modal, dan harga jualnya.',
                    url: @json(route('data_master.vouchers.index')),
                    path: @json(rtrim(parse_url(route('data_master.vouchers.index'), PHP_URL_PATH) ?? '', '/'))
                },
                {
                    group: 'Setting POS',
                    title: 'Data Master Stok Produk',
                    desc: 'Atur jumlah stok awal produk pada tiap cabang agar siap dijual dan otomatis terpotong saat transaksi POS.',
                    url: @json(route('data_master.produk_konter.index')),
                    path: @json(rtrim(parse_url(route('data_master.produk_konter.index'), PHP_URL_PATH) ?? '', '/'))
                }
            ],
            trxSaldoSteps: [{
                    group: 'Tombol Aksi',
                    title: 'Tombol Tambah',
                    desc: 'Menambah modal baru ke kas laci atau rekening bank (suntik modal).',
                    matchText: 'Tambah'
                },
                {
                    group: 'Tombol Aksi',
                    title: 'Tombol Pengeluaran',
                    desc: 'Mengurangi saldo kas/bank untuk membayar biaya operasional sesuai kategori Akun Pengeluaran.',
                    matchText: 'Pengeluaran'
                },
                {
                    group: 'Tombol Aksi',
                    title: 'Tombol Oper',
                    desc: 'Memindahkan saldo antar akun internal atau antar cabang (setor tunai ke bank, tarik kas, atau deposit server pulsa).',
                    matchText: 'Oper'
                }
            ]
        };
    </script>

    <div x-data="{
        open: false,
        mode: 'sidebar',
        idx: 0,
        activeEl: null,
        rect: { top: 0, left: 0, width: 0, height: 0, found: false },
        steps: [],
        storageKey() {
            const uid = window.__omzetlyGuideConfig.userId;
            return this.mode === 'trx_saldo' ?
                'omzetly_trx_saldo_guide_' + uid :
                'omzetly_setup_guide_' + uid;
        },
        init() {
            const cfg = window.__omzetlyGuideConfig;
            const currentPath = window.location.pathname.replace(/\/+$/, '');
    
            if (currentPath === cfg.trxPath) {
                this.mode = 'trx_saldo';
                this.steps = cfg.trxSaldoSteps.filter(s => this.findActionBtn(s.matchText) !== null);
            } else {
                this.mode = 'sidebar';
                this.steps = cfg.sidebarSteps.filter(s => this.findLink(s.path) !== null);
            }
    
            if (this.steps.length && !localStorage.getItem(this.storageKey())) {
                setTimeout(() => this.mulai(), 350);
            }
        },
        findLink(path) {
            const links = document.querySelectorAll('#logo-sidebar a[href]');
            for (const a of links) {
                try {
                    if (new URL(a.href).pathname.replace(/\/+$/, '') === path) return a;
                } catch (e) {}
            }
            return null;
        },
        findActionBtn(label) {
            const buttons = document.querySelectorAll('main button');
            for (const btn of buttons) {
                if (btn.textContent.trim() === label && btn.offsetParent !== null) {
                    return btn;
                }
            }
            return null;
        },
        bersihkanSorotan() {
            if (this.activeEl) {
                this.activeEl.classList.remove(
                    'ring-2', 'ring-[#1d62fb]', 'ring-white', 'ring-offset-2',
                    'bg-blue-50', 'dark:bg-gray-700', 'rounded-lg'
                );
                this.activeEl = null;
            }
        },
        ukurPosisi(el) {
            const r = el.getBoundingClientRect();
            this.rect = {
                top: Math.round(r.top),
                left: Math.round(r.left),
                width: Math.round(r.width),
                height: Math.round(r.height),
                found: r.width > 0 && r.height > 0
            };
        },
        cardStyle() {
            const vw = window.innerWidth;
            const vh = window.innerHeight;
    
            if (this.mode === 'trx_saldo' && this.rect.found) {
                const cardW = Math.min(320, vw - 24);
                const leftPos = Math.min(Math.max(this.rect.left - 20, 12), vw - cardW - 12);
                const topPos = Math.min(this.rect.top + this.rect.height + 14, vh - 230);
                return 'left:' + leftPos + 'px;top:' + topPos + 'px;width:' + cardW + 'px;';
            }
    
            if (vw >= 640 && this.rect.found) {
                const leftPos = this.rect.left + this.rect.width + 18;
                const maxWidth = Math.min(320, vw - leftPos - 16);
                const topPos = Math.min(Math.max(this.rect.top - 10, 66), vh - 280);
                return 'left:' + leftPos + 'px;top:' + topPos + 'px;width:' + maxWidth + 'px;';
            }
    
            // Mobile (< 640px): hindari menu jika posisinya di bagian bawah layar
            if (this.rect.found && this.rect.top > vh * 0.45) {
                return 'left:12px;right:12px;top:66px;width:auto;';
            }
    
            return 'left:12px;right:12px;bottom:12px;width:auto;';
        },
        mulai() {
            if (!this.steps.length) return;
            this.idx = 0;
            this.open = true;
            this.sorot();
        },
        next() {
            if (this.idx < this.steps.length - 1) {
                this.idx++;
                this.sorot();
            }
        },
        prev() {
            if (this.idx > 0) {
                this.idx--;
                this.sorot();
            }
        },
        sorot() {
            const step = this.steps[this.idx];
            if (!step) return;
    
            this.bersihkanSorotan();
    
            if (this.mode === 'trx_saldo') {
                this.$nextTick(() => {
                    const btn = this.findActionBtn(step.matchText);
                    if (!btn) {
                        this.rect.found = false;
                        return;
                    }
                    btn.scrollIntoView({ behavior: 'auto', block: 'center' });
                    requestAnimationFrame(() => {
                        btn.classList.add('ring-2', 'ring-white', 'ring-offset-2');
                        this.activeEl = btn;
                        this.ukurPosisi(btn);
                    });
                });
                return;
            }
    
            if (typeof sidebarOpen !== 'undefined') {
                sidebarOpen = true;
            }
    
            this.$nextTick(() => {
                const link = this.findLink(step.path);
                if (!link) {
                    this.rect.found = false;
                    return;
                }
    
                const parentUl = link.closest('ul');
                if (parentUl && parentUl.parentElement && parentUl.parentElement.tagName === 'LI') {
                    const isHidden = parentUl.offsetParent === null || parentUl.classList.contains('hidden');
                    if (isHidden) {
                        const toggleBtn = parentUl.parentElement.querySelector('button');
                        if (toggleBtn) toggleBtn.click();
                    }
                }
    
                setTimeout(() => {
                    link.scrollIntoView({ behavior: 'auto', block: 'center' });
                    requestAnimationFrame(() => {
                        link.classList.add('ring-2', 'ring-[#1d62fb]', 'bg-blue-50', 'dark:bg-gray-700', 'rounded-lg');
                        this.activeEl = link;
                        this.ukurPosisi(link);
                    });
                }, 120);
            });
        },
        selesai() {
            this.bersihkanSorotan();
            localStorage.setItem(this.storageKey(), '1');
            this.open = false;
        }
    }" @buka-panduan.window="mulai()" @resize.window="if (open && activeEl) ukurPosisi(activeEl)"
        @keydown.escape.window="if (open) selesai()" x-show="open" x-cloak class="fixed inset-0 z-50 pointer-events-none">

        {{-- Spotlight Cutout --}}
        <template x-if="rect.found">
            <div class="fixed rounded-xl pointer-events-none transition-all duration-150 ring-2 ring-[#1d62fb]"
                :style="'top:' + (rect.top - 2) + 'px;left:' + (rect.left - 2) + 'px;width:' + (rect.width + 4) + 'px;height:' +
                (rect.height + 4) + 'px;box-shadow:0 0 0 9999px rgba(15,23,42,0.58);'">
            </div>
        </template>

        <template x-if="!rect.found">
            <div class="fixed inset-0 bg-slate-900/58 pointer-events-auto"></div>
        </template>

        {{-- Kartu Penjelasan --}}
        <div x-show="steps.length > 0"
            class="pointer-events-auto fixed bg-white rounded-xl border border-slate-300 shadow-2xl overflow-hidden transition-all duration-150"
            :style="cardStyle()">

            {{-- Header --}}
            <div class="px-3.5 py-2 bg-slate-100 border-b border-slate-300 flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-800 tabular-nums"
                        x-text="(idx + 1) + '/' + steps.length"></span>
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-extrabold uppercase text-white"
                        :class="steps[idx]?.group === 'Setting POS' ? 'bg-[#1d62fb]' : 'bg-slate-900'"
                        x-text="steps[idx]?.group"></span>
                </div>
                <button type="button" @click="selesai()"
                    class="text-[11px] font-bold text-slate-600 hover:text-slate-950">
                    Lewati
                </button>
            </div>

            {{-- Progress Bar --}}
            <div class="w-full bg-slate-200 h-1">
                <div class="bg-[#1d62fb] h-1 transition-all duration-200"
                    :style="'width:' + (((idx + 1) / steps.length) * 100) + '%'"></div>
            </div>

            {{-- Isi Panduan --}}
            <div class="p-3.5 space-y-2">
                <h3 class="text-sm font-extrabold text-slate-950 leading-snug"
                    x-text="(idx + 1) + '. ' + (steps[idx]?.title ?? '')"></h3>
                <p class="text-xs text-slate-600 leading-relaxed" x-text="steps[idx]?.desc"></p>

                <template x-if="steps[idx]?.url">
                    <div class="pt-0.5">
                        <a :href="steps[idx]?.url" @click="selesai()"
                            class="inline-flex items-center gap-1 text-xs font-extrabold text-[#1d62fb] hover:underline">
                            Buka Menu Ini &rarr;
                        </a>
                    </div>
                </template>
            </div>

            {{-- Navigasi --}}
            <div class="px-3.5 py-2 bg-slate-50 border-t border-slate-300 flex items-center justify-between gap-2">
                <button type="button" x-show="idx > 0" @click="prev()"
                    class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-xs font-bold text-slate-800">
                    &larr; Kembali
                </button>
                <div x-show="idx === 0"></div>

                <button type="button" x-show="idx < steps.length - 1" @click="next()"
                    class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-xs font-bold text-white">
                    Selanjutnya &rarr;
                </button>

                <button type="button" x-show="idx === steps.length - 1" x-cloak @click="selesai()"
                    class="px-3 py-1.5 rounded-lg bg-[#1d62fb] hover:bg-blue-700 text-xs font-bold text-white">
                    Selesai
                </button>
            </div>
        </div>
    </div>
@endif
