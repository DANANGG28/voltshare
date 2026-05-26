<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-grid-900">Marketplace Energi</h2>
                <p class="text-sm text-grid-500 mt-1">Listing aktif dari Prosumer di sekitarmu.</p>
            </div>
            <span class="badge-solar"><span class="h-2 w-2 rounded-full bg-solar-500 animate-pulse"></span> live</span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="card-pad flex flex-col sm:flex-row gap-3 sm:items-center">
            <div class="flex-1">
                <label class="stat-label">Cari</label>
                <input type="text" placeholder="Nama Prosumer / kecamatan" class="mt-1 w-full rounded-lg border-grid-300 focus:ring-volt-400 focus:border-volt-400">
            </div>
            <div>
                <label class="stat-label">Urutkan</label>
                <select class="mt-1 rounded-lg border-grid-300 focus:ring-volt-400 focus:border-volt-400">
                    <option>Harga termurah</option>
                    <option>Stok terbanyak</option>
                    <option>Terdekat</option>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ([
                ['name' => 'Budi S.',   'loc' => 'Bandung Wetan', 'kwh' => 32.5, 'price' => 1050, 'sold' => 0,  'id' => '1'],
                ['name' => 'Sari D.',   'loc' => 'Cibeunying',    'kwh' => 18.0, 'price' => 1100, 'sold' => 4,  'id' => '2'],
                ['name' => 'UMKM Tani', 'loc' => 'Lembang',       'kwh' => 64.0, 'price' => 950,  'sold' => 22, 'id' => '3'],
                ['name' => 'Andi W.',   'loc' => 'Coblong',       'kwh' => 12.0, 'price' => 1080, 'sold' => 0,  'id' => '4'],
                ['name' => 'Rina P.',   'loc' => 'Sukajadi',      'kwh' => 28.5, 'price' => 1020, 'sold' => 8,  'id' => '5'],
                ['name' => 'Dimas A.',  'loc' => 'Antapani',      'kwh' => 9.0,  'price' => 1150, 'sold' => 0,  'id' => '6'],
            ] as $l)
                @php
                    $remaining = $l['kwh'] - $l['sold'];
                    $pct = $l['kwh'] > 0 ? round(($l['sold'] / $l['kwh']) * 100) : 0;
                @endphp
                <a href="{{ route('marketplace.show', $l['id']) }}" class="card-pad block hover:shadow-md transition group">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="h-10 w-10 rounded-xl bg-gradient-to-br from-volt-300 to-volt-500 flex items-center justify-center font-bold text-grid-900">
                                {{ substr($l['name'], 0, 1) }}
                            </span>
                            <div>
                                <p class="font-semibold text-grid-900">{{ $l['name'] }}</p>
                                <p class="text-xs text-grid-500">{{ $l['loc'] }}</p>
                            </div>
                        </div>
                        <span class="badge-{{ $l['sold'] > 0 ? 'volt' : 'solar' }}">
                            {{ $l['sold'] > 0 ? 'partial' : 'aktif' }}
                        </span>
                    </div>

                    <div class="mt-4">
                        <div class="flex items-baseline justify-between">
                            <span class="text-3xl font-extrabold text-grid-900">{{ number_format($remaining, 1) }}</span>
                            <span class="text-sm text-grid-500">/ {{ number_format($l['kwh'], 1) }} kWh</span>
                        </div>
                        <div class="mt-2 h-1.5 rounded-full bg-grid-100 overflow-hidden">
                            <div class="h-full bg-volt-500" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-sm font-bold text-solar-600">Rp {{ number_format($l['price'], 0, ',', '.') }} <span class="text-grid-500 font-normal">/kWh</span></p>
                        <span class="text-sm font-semibold text-volt-700 group-hover:text-volt-600">Beli →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
