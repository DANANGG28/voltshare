<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('marketplace.index') }}" class="text-sm text-grid-500 hover:text-grid-900">← Kembali ke marketplace</a>
        <h2 class="text-2xl font-bold text-grid-900 mt-1">Detail Listing #{{ $listingId }}</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto py-8 px-4 sm:px-6 lg:px-8 grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-voltshare.section title="Informasi Penjual">
                <div class="flex items-center gap-4">
                    <span class="h-14 w-14 rounded-2xl bg-gradient-to-br from-volt-300 to-volt-500 flex items-center justify-center font-bold text-grid-900 text-xl">B</span>
                    <div>
                        <p class="font-semibold text-grid-900">Budi S.</p>
                        <p class="text-sm text-grid-500">Bandung Wetan • Verified Prosumer</p>
                    </div>
                </div>
            </x-voltshare.section>

            <x-voltshare.section title="Listing">
                <dl class="grid sm:grid-cols-2 gap-4">
                    <div><dt class="stat-label">Stok Tersisa</dt><dd class="stat-value">32.5 kWh</dd></div>
                    <div><dt class="stat-label">Harga / kWh</dt><dd class="stat-value text-solar-600">Rp 1.050</dd></div>
                    <div><dt class="stat-label">Status</dt><dd><span class="badge-solar">aktif</span></dd></div>
                    <div><dt class="stat-label">Dibuat</dt><dd class="text-sm text-grid-700">2026-05-25 09:14</dd></div>
                </dl>
            </x-voltshare.section>
        </div>

        <x-voltshare.section title="Beli Energi">
            <form class="space-y-4">
                <div>
                    <label class="stat-label">Jumlah kWh</label>
                    <input type="number" min="1" max="32" step="0.5" value="10"
                           class="mt-1 w-full rounded-lg border-grid-300 focus:ring-volt-400 focus:border-volt-400">
                </div>
                <div class="card-pad bg-grid-50 border-grid-200">
                    <div class="flex justify-between text-sm"><span>Subtotal</span><span>Rp 10.500</span></div>
                    <div class="flex justify-between text-sm"><span>Platform fee (3%)</span><span>Rp 315</span></div>
                    <div class="flex justify-between text-sm"><span>Toll fee PLN</span><span>Rp 2.000</span></div>
                    <div class="border-t border-grid-200 mt-2 pt-2 flex justify-between font-bold"><span>Total bayar</span><span>Rp 12.815</span></div>
                </div>
                <button type="button" class="btn-primary w-full">Bayar via Xendit</button>
                <p class="text-xs text-grid-500">QRIS • VA • E-wallet • Transfer Bank</p>
            </form>
        </x-voltshare.section>
    </div>
</x-app-layout>
