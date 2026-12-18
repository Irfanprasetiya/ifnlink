{{-- File: resources/views/layouts/sidebar.blade.php --}}
<nav id="logo-sidebar" aria-label="Menu Sidebar"
    class="h-full bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700 flex flex-col">

    {{-- Container untuk Menu (Bisa di-scroll) --}}
    <div class="px-3 flex-1 overflow-y-auto overscroll-contain pb-4">
        <ul class="space-y-1 font-medium pt-4">
            @auth
                @php
                    $tenant = Auth::user()->tenant;
                    $isLocked = $tenant && $tenant->isLocked();
                    $isPaidPlan = $tenant && $tenant->plan && $tenant->plan->harga > 0;
                    $role = Auth::user()->role;
                @endphp

                {{-- ============================================ --}}
                {{-- ROLE: SUPER ADMIN (OWNER) --}}
                {{-- ============================================ --}}
                @if ($role === 'super_admin')
                    {{-- ===== MENU UTAMA ===== --}}
                    <x-sidebar-section label="Menu Utama" />
                    <x-sidebar-menu label="Dashboard" route="dashboard" icon="dashboard" active="dashboard" :locked="$isLocked" />

                    {{-- ===== TRANSAKSI ===== --}}
                    <x-sidebar-section label="Transaksi" />
                    <x-sidebar-menu label="Saldo Awal" route="saldo.index" icon="pengeluaran" active="saldo*"
                        :locked="$isLocked" />
                    <x-sidebar-menu-dropdown label="Transaksi" icon="transaksi" :locked="$isLocked">
                        <x-sidebar-menu label="Transaksi Saldo" route="trx-bank.index" active="trx-bank.*"
                            :locked="$isLocked" />
                    </x-sidebar-menu-dropdown>
                    <x-sidebar-menu label="Daftar Retur" route="admin.retur.index" icon="retur" active="admin.retur*"
                        :locked="$isLocked" />
                    <x-sidebar-menu-dropdown label="Laporan Transaksi" icon="laporan-transaksi" :locked="$isLocked">
                        <x-sidebar-menu label="Laporan Saldo" route="laporan-bank.admin.index" active="laporan-bank*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Laporan POS" route="admin.pos.laporan" active="admin.pos.laporan*"
                            :locked="$isLocked" />
                    </x-sidebar-menu-dropdown>

                    {{-- ===== DATA MASTER ===== --}}
                    <x-sidebar-section label="Data Master" />
                    <x-sidebar-menu-dropdown label="Data Master" icon="data-master" :locked="$isLocked">
                        <x-sidebar-menu label="Cabang" route="data_master.cabang.index" active="data_master.cabang*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Daftar Bank" route="data_master.daftar_bank.index"
                            active="data_master.daftar_bank*" :locked="$isLocked" />
                        <x-sidebar-menu label="Kategori" route="data_master.kategoris.index" active="data_master.kategoris*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Produk" route="data_master.vouchers.index" active="data_master.vouchers*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Stok Produk" route="data_master.produk_konter.index"
                            active="data_master.produk_konter*" :locked="$isLocked" />
                        <x-sidebar-menu label="Harga Cabang" route="harga-cabang.index" active="harga-cabang*"
                            :locked="$isLocked" />
                    </x-sidebar-menu-dropdown>

                    {{-- ===== STOK ===== --}}
                    <x-sidebar-section label="Stok" />
                    <x-sidebar-menu label="Barang Masuk" route="barang_masuk.index" icon="barang-masuk"
                        active="barang_masuk*" :locked="$isLocked" />
                    <x-sidebar-menu label="Barang Keluar" route="barang_keluar.index" icon="barang-keluar"
                        active="barang_keluar*" :locked="$isLocked" />
                    <x-sidebar-menu label="Mutasi Stok" route="mutasi_stok.index" icon="mutasi-stok" active="mutasi_stok*"
                        :locked="$isLocked" />
                    @if ($isPaidPlan)
                        <x-sidebar-menu label="Stok Opname" route="data_master.stok_opname.index" icon="stok-opname"
                            active="data_master.stok_opname*" :locked="$isLocked" />
                        <x-sidebar-menu label="Riwayat Stok" route="stok_history.index" icon="riwayat-stok"
                            active="stok_history.index*" :locked="$isLocked" />
                        <x-sidebar-menu label="Laporan Stok" route="stok_history.laporan" icon="laporan-stok"
                            active="stok_history.laporan*" :locked="$isLocked" />
                    @else
                        <x-sidebar-menu label="Stok Opname" route="data_master.stok_opname.index" icon="stok-opname"
                            badge="PRO" active="data_master.stok_opname*" :locked="true" />
                        <x-sidebar-menu label="Riwayat Stok" route="stok_history.index" icon="riwayat-stok" badge="PRO"
                            active="stok_history.index*" :locked="true" />
                        <x-sidebar-menu label="Laporan Stok" route="stok_history.laporan" icon="laporan-stok" badge="PRO"
                            active="stok_history.laporan*" :locked="true" />
                    @endif

                    {{-- ===== LAPORAN ===== --}}
                    <x-sidebar-section label="Laporan" />
                    @if ($isPaidPlan)
                        <x-sidebar-menu label="Laporan Saldo" route="laporan_saldo.index" icon="laporan-saldo"
                            active="laporan_saldo*" :locked="$isLocked" />
                        <x-sidebar-menu label="Laba Rugi" route="laba_rugi.index" icon="laba-rugi" active="laba_rugi*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Rekap" route="rekap.index" icon="rekap" active="rekap*"
                            :locked="$isLocked" />
                    @else
                        <x-sidebar-menu label="Laporan Saldo" route="laporan_saldo.index" icon="laporan-saldo"
                            badge="PRO" active="laporan_saldo*" :locked="true" />
                        <x-sidebar-menu label="Laba Rugi" route="laba_rugi.index" icon="laba-rugi" badge="PRO"
                            active="laba_rugi*" :locked="true" />
                        <x-sidebar-menu label="Rekap" route="rekap.index" icon="rekap" badge="PRO"
                            active="rekap*" :locked="true" />
                    @endif

                    {{-- ===== PENGATURAN ===== --}}
                    <x-sidebar-section label="Pengaturan" />
                    <x-sidebar-menu label="Profile Toko" route="profile-toko.index" icon="store"
                        active="profile-toko*" :locked="$isLocked" />
                    <x-sidebar-menu label="Kelola User" route="users.index" icon="users" active="users*"
                        :locked="$isLocked" />
                    <x-sidebar-menu label="Status Langganan" route="status.langganan" icon="status-langganan"
                        active="status*" :locked="false" />

                    {{-- ===== BANTUAN ===== --}}
                    <x-sidebar-section label="Bantuan" />
                    <x-sidebar-menu label="Masukan & Bantuan" route="bantuan.index" active="bantuan.*"
                        :locked="false" />
                @endif

                {{-- ============================================ --}}
                {{-- ROLE: ADMIN --}}
                {{-- ============================================ --}}
                @if ($role === 'admin')
                    {{-- ===== MENU UTAMA ===== --}}
                    <x-sidebar-section label="Menu Utama" />
                    <x-sidebar-menu label="Dashboard" route="dashboard" icon="dashboard" active="dashboard"
                        :locked="$isLocked" />

                    {{-- ===== TRANSAKSI ===== --}}
                    <x-sidebar-section label="Transaksi" />
                    <x-sidebar-menu label="Saldo Awal" route="saldo.index" icon="pengeluaran" active="saldo*"
                        :locked="$isLocked" />
                    <x-sidebar-menu-dropdown label="Transaksi" icon="transaksi" :locked="$isLocked">
                        <x-sidebar-menu label="Transaksi Saldo" route="trx-bank.index" active="trx-bank.*"
                            :locked="$isLocked" />
                    </x-sidebar-menu-dropdown>
                    <x-sidebar-menu label="Daftar Retur" route="admin.retur.index" icon="retur" active="admin.retur*"
                        :locked="$isLocked" />
                    <x-sidebar-menu-dropdown label="Laporan Transaksi" icon="laporan-transaksi" :locked="$isLocked">
                        <x-sidebar-menu label="Laporan Agen" route="laporan-bank.admin.index" active="laporan-bank*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Laporan POS" route="admin.pos.laporan" active="admin.pos.laporan*"
                            :locked="$isLocked" />
                    </x-sidebar-menu-dropdown>

                    {{-- ===== DATA MASTER ===== --}}
                    <x-sidebar-section label="Data Master" />
                    <x-sidebar-menu-dropdown label="Data Master" icon="data-master" :locked="$isLocked">
                        <x-sidebar-menu label="Cabang" route="data_master.cabang.index" active="data_master.cabang*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Daftar Bank" route="data_master.daftar_bank.index"
                            active="data_master.daftar_bank*" :locked="$isLocked" />
                        <x-sidebar-menu label="Akun Pengeluaran" route="data_master.akun_pengeluaran.index"
                            active="data_master.akun_pengeluaran*" :locked="$isLocked" />
                        <x-sidebar-menu label="Kategori" route="data_master.kategoris.index"
                            active="data_master.kategoris*" :locked="$isLocked" />
                        <x-sidebar-menu label="Produk" route="data_master.vouchers.index" active="data_master.vouchers*"
                            :locked="$isLocked" />
                        <x-sidebar-menu label="Stok Produk" route="data_master.produk_konter.index"
                            active="data_master.produk_konter*" :locked="$isLocked" />
                        <x-sidebar-menu label="Harga Cabang" route="harga-cabang.index" active="harga-cabang*"
                            :locked="$isLocked" />
                    </x-sidebar-menu-dropdown>

                    {{-- ===== STOK ===== --}}
                    <x-sidebar-section label="Stok" />
                    <x-sidebar-menu label="Barang Masuk" route="barang_masuk.index" icon="barang-masuk"
                        active="barang_masuk*" :locked="$isLocked" />
                    <x-sidebar-menu label="Barang Keluar" route="barang_keluar.index" icon="barang-keluar"
                        active="barang_keluar*" :locked="$isLocked" />
                    <x-sidebar-menu label="Mutasi Stok" route="mutasi_stok.index" icon="mutasi-stok"
                        active="mutasi_stok*" :locked="$isLocked" />
                    @if ($isPaidPlan)
                        <x-sidebar-menu label="Stok Opname" route="data_master.stok_opname.index" icon="stok-opname"
                            active="data_master.stok_opname*" :locked="$isLocked" />
                        <x-sidebar-menu label="Riwayat Stok" route="stok_history.index" icon="riwayat-stok"
                            active="stok_history.index*" :locked="$isLocked" />
                        <x-sidebar-menu label="Laporan Stok" route="stok_history.laporan" icon="laporan-stok"
                            active="stok_history.laporan*" :locked="$isLocked" />
                    @else
                        <x-sidebar-menu label="Stok Opname" route="data_master.stok_opname.index" icon="stok-opname"
                            badge="PRO" active="data_master.stok_opname*" :locked="true" />
                        <x-sidebar-menu label="Riwayat Stok" route="stok_history.index" icon="riwayat-stok"
                            badge="PRO" active="stok_history.index*" :locked="true" />
                        <x-sidebar-menu label="Laporan Stok" route="stok_history.laporan" icon="laporan-stok"
                            badge="PRO" active="stok_history.laporan*" :locked="true" />
                    @endif

                    {{-- ===== LAPORAN ===== --}}
                    <x-sidebar-section label="Laporan" />
                    @if ($isPaidPlan)
                        <x-sidebar-menu label="Rekap" route="rekap.index" icon="rekap" active="rekap*"
                            :locked="$isLocked" />
                    @else
                        <x-sidebar-menu label="Rekap" route="rekap.index" icon="rekap" badge="PRO"
                            active="rekap*" :locked="true" />
                    @endif

                    {{-- ===== PENGATURAN ===== --}}
                    <x-sidebar-section label="Pengaturan" />
                    <x-sidebar-menu label="Kelola Akun" route="users.index" icon="users" active="users*"
                        :locked="$isLocked" />
                    <x-sidebar-menu label="Status Langganan" route="status.langganan" icon="status-langganan"
                        active="status*" :locked="false" />

                    {{-- ===== BANTUAN ===== --}}
                    <x-sidebar-section label="Bantuan" />
                    <x-sidebar-menu label="Masukan & Bantuan" route="bantuan.index" active="bantuan.*"
                        :locked="false" />
                @endif

                {{-- ============================================ --}}
                {{-- ROLE: DEVELOPER --}}
                {{-- ============================================ --}}
                @if ($role === 'developer')
                    <x-developer.dev-menu />
                @endif
            @endauth
        </ul>
    </div>
</nav>
