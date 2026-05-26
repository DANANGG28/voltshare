<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-grid-900">Listing Saya</h2>
            <a href="{{ route('prosumer.listings.create') }}" class="btn-primary">+ Buat Listing</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <x-voltshare.section>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-grid-500 border-b border-grid-200">
                        <tr><th class="py-2">Stok</th><th>Terjual</th><th>Harga/kWh</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-grid-100">
                        @foreach ([
                            ['20', '5', '1.050', 'partially_filled'],
                            ['15', '0', '1.100', 'active'],
                            ['10', '10', '1.000', 'closed'],
                        ] as $r)
                            <tr>
                                <td class="py-3 font-medium">{{ $r[0] }} kWh</td>
                                <td>{{ $r[1] }} kWh</td>
                                <td>Rp {{ $r[2] }}</td>
                                <td><span class="badge-grid">{{ str_replace('_', ' ', $r[3]) }}</span></td>
                                <td>
                                    <button class="text-grid-500 hover:text-grid-900 text-xs">Edit</button>
                                    <button class="text-rose-600 hover:text-rose-700 text-xs ml-2">Tutup</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-voltshare.section>
    </div>
</x-app-layout>
