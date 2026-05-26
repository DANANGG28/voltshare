<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-grid-900">Settlement Bulanan</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="grid sm:grid-cols-3 gap-4">
            <x-voltshare.stat-card label="Toll Fee Terkumpul" value="Rp 2.4jt" tone="grid" />
            <x-voltshare.stat-card label="Pembayaran ke Prosumer" value="Rp 11.6jt" tone="solar" />
            <x-voltshare.stat-card label="Periode" value="Mei 2026" tone="volt" />
        </div>

        <x-voltshare.section title="Aksi Settlement">
            <div class="flex flex-wrap gap-3">
                <button class="btn-primary">Generate Laporan PLN (CSV)</button>
                <button class="btn-secondary">Cairkan ke Prosumer Wallet</button>
                <button class="btn-outline">Lihat Audit Log</button>
            </div>
        </x-voltshare.section>
    </div>
</x-app-layout>
