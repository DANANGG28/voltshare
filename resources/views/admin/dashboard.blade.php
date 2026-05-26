<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-grid-900">Admin Dashboard</h2>
            <p class="text-sm text-grid-500 mt-1">Pantau platform, pengguna, dan transaksi.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-voltshare.stat-card label="Total Prosumer" value="124" tone="volt" />
            <x-voltshare.stat-card label="Total Consumer" value="487" tone="solar" />
            <x-voltshare.stat-card label="Volume kWh (Bulan)" value="12.4k" unit="kWh" tone="grid" />
            <x-voltshare.stat-card label="Pendapatan Platform" value="Rp 4.8jt" tone="solar" />
        </div>

        <div class="grid lg:grid-cols-2 gap-6">
            <x-voltshare.section title="Verifikasi Tertunda">
                <p class="text-sm text-grid-500">Daftar Prosumer yang menunggu verifikasi KTP &amp; nomor meter.</p>
                <a href="{{ route('admin.users.index') }}" class="btn-outline mt-4 inline-flex">Lihat antrean →</a>
            </x-voltshare.section>

            <x-voltshare.section title="Settlement Bulanan">
                <p class="text-sm text-grid-500">Generate laporan toll fee untuk PLN dan transfer ke Prosumer wallet.</p>
                <a href="{{ route('admin.settlements.index') }}" class="btn-secondary mt-4 inline-flex">Buka modul settlement</a>
            </x-voltshare.section>
        </div>
    </div>
</x-app-layout>
