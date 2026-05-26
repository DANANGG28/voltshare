<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-grid-900">Dashboard Consumer</h2>
            <p class="text-sm text-grid-500 mt-1">Riwayat pembelian listrik surya kamu.</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid sm:grid-cols-3 gap-4">
            <x-voltshare.stat-card label="kWh Dibeli Bulan Ini" value="86.5" unit="kWh" tone="volt" />
            <x-voltshare.stat-card label="Estimasi Hemat vs PLN" value="Rp 38k" tone="solar" delta="vs Rp 1.444 / kWh" />
            <x-voltshare.stat-card label="Order Aktif" value="1" unit="order" tone="grid" />
        </div>

        <x-voltshare.section title="Riwayat Pembelian"
            :action="view('partials.section-link', ['href' => route('consumer.orders.index'), 'label' => 'Lihat semua →'])">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-grid-500 border-b border-grid-200">
                        <tr><th class="py-2">Tanggal</th><th>Prosumer</th><th>kWh</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-grid-100">
                        @foreach ([
                            ['2026-05-25', 'Budi S.',   '12.0', 'Rp 13.200', 'settled'],
                            ['2026-05-22', 'UMKM Tani', '25.0', 'Rp 25.500', 'delivered'],
                            ['2026-05-20', 'Sari D.',   '8.5',  'Rp 9.350',  'pending_payment'],
                        ] as $r)
                            <tr>
                                <td class="py-3 text-grid-600">{{ $r[0] }}</td>
                                <td class="font-medium">{{ $r[1] }}</td>
                                <td>{{ $r[2] }}</td>
                                <td>{{ $r[3] }}</td>
                                <td><span class="badge-grid">{{ $r[4] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-voltshare.section>
    </div>
</x-app-layout>
