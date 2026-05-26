<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('prosumer.listings.index') }}" class="text-sm text-grid-500 hover:text-grid-900">← Kembali</a>
        <h2 class="text-2xl font-bold text-grid-900 mt-1">Buat Listing Baru</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <x-voltshare.section>
            <form class="space-y-4">
                <div>
                    <label class="stat-label">Jumlah kWh</label>
                    <input type="number" step="0.1" placeholder="contoh: 25"
                           class="mt-1 w-full rounded-lg border-grid-300 focus:ring-volt-400 focus:border-volt-400">
                    <p class="text-xs text-grid-500 mt-1">Saldo Daya Tersedia: <span class="font-semibold text-grid-700">42.5 kWh</span></p>
                </div>
                <div>
                    <label class="stat-label">Harga / kWh (Rp)</label>
                    <input type="number" placeholder="1050"
                           class="mt-1 w-full rounded-lg border-grid-300 focus:ring-volt-400 focus:border-volt-400">
                    <p class="text-xs text-grid-500 mt-1">Tarif PLN: Rp 1.444 / kWh — pasang lebih murah agar laku.</p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" class="btn-primary flex-1">Publish Listing</button>
                    <a href="{{ route('prosumer.listings.index') }}" class="btn-outline">Batal</a>
                </div>
            </form>
        </x-voltshare.section>
    </div>
</x-app-layout>
