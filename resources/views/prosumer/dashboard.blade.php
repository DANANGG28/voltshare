<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-grid-900">Dashboard Prosumer</h2>
                <p class="text-sm text-grid-500 mt-1">Pantau produksi, surplus, dan penjualan kWh kamu.</p>
            </div>
            <a href="{{ route('prosumer.listings.create') }}" class="btn-primary">+ Buat Listing</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-voltshare.stat-card label="Daya Tersedia" value="42.5" unit="kWh" tone="volt" delta="+ 8.2 kWh hari ini" />
            <x-voltshare.stat-card label="Terjual Bulan Ini" value="318" unit="kWh" tone="solar" delta="+ 12% vs bulan lalu" />
            <x-voltshare.stat-card label="Pendapatan Bulan Ini" value="Rp 312k" tone="solar" delta="net setelah fee" />
            <x-voltshare.stat-card label="Listing Aktif" value="3" unit="listing" tone="grid" />
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <x-voltshare.section title="Produksi vs Surplus (24 jam)" subtitle="Data real-time dari Smart Meter" class="lg:col-span-2">
                <canvas id="productionChart" height="120"></canvas>
            </x-voltshare.section>

            <x-voltshare.section title="Listing Saya">
                <ul class="space-y-3 text-sm">
                    @foreach ([
                        ['kwh' => '20', 'price' => '1.050', 'sold' => '5', 'status' => 'partially_filled'],
                        ['kwh' => '15', 'price' => '1.100', 'sold' => '0', 'status' => 'active'],
                    ] as $l)
                        <li class="flex items-center justify-between p-3 rounded-lg bg-grid-50">
                            <div>
                                <p class="font-semibold">{{ $l['kwh'] }} kWh @ Rp {{ $l['price'] }}</p>
                                <p class="text-xs text-grid-500">terjual {{ $l['sold'] }} kWh</p>
                            </div>
                            <span class="badge-{{ $l['status'] === 'active' ? 'solar' : 'volt' }}">
                                {{ str_replace('_', ' ', $l['status']) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('prosumer.listings.index') }}" class="mt-4 block text-center text-sm font-semibold text-volt-700 hover:text-volt-600">
                    Kelola semua listing →
                </a>
            </x-voltshare.section>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('productionChart');
            if (!ctx || typeof Chart === 'undefined') return;
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['00','03','06','09','12','15','18','21'],
                    datasets: [
                        { label: 'Produksi (kWh)', data: [0,0,2,8,14,12,4,0], borderColor: '#f5b800', backgroundColor: 'rgba(245,184,0,0.15)', fill: true, tension: 0.4 },
                        { label: 'Surplus (kWh)', data: [0,0,1,5,10,8,2,0], borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.15)', fill: true, tension: 0.4 },
                    ],
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } },
            });
        });
    </script>
    @endpush
</x-app-layout>
