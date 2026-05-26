<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-grid-900">Riwayat Order</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <x-voltshare.section>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-grid-500 border-b border-grid-200">
                        <tr><th class="py-2">Tanggal</th><th>Order ID</th><th>Prosumer</th><th>kWh</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-grid-100">
                        @foreach ([
                            ['2026-05-25', 'ORD-0125', 'Budi S.',   '12.0', 'Rp 13.200', 'settled'],
                            ['2026-05-22', 'ORD-0118', 'UMKM Tani', '25.0', 'Rp 25.500', 'delivered'],
                            ['2026-05-20', 'ORD-0109', 'Sari D.',   '8.5',  'Rp 9.350',  'pending_payment'],
                        ] as $r)
                            <tr>
                                <td class="py-3 text-grid-600">{{ $r[0] }}</td>
                                <td class="font-mono text-xs">{{ $r[1] }}</td>
                                <td class="font-medium">{{ $r[2] }}</td>
                                <td>{{ $r[3] }}</td>
                                <td>{{ $r[4] }}</td>
                                <td><span class="badge-grid">{{ $r[5] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-voltshare.section>
    </div>
</x-app-layout>
