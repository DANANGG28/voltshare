<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-grid-900">Manajemen Pengguna</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <x-voltshare.section>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-grid-500 border-b border-grid-200">
                        <tr><th class="py-2">Nama</th><th>Email</th><th>Role</th><th>Verifikasi</th><th>Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-grid-100">
                        @foreach ([
                            ['Budi Santoso', 'budi@example.com', 'prosumer', 'pending'],
                            ['Sari Dewi',    'sari@example.com', 'prosumer', 'verified'],
                            ['Andi Wijaya',  'andi@example.com', 'consumer', 'verified'],
                        ] as $u)
                            <tr>
                                <td class="py-3 font-medium">{{ $u[0] }}</td>
                                <td class="text-grid-600">{{ $u[1] }}</td>
                                <td><span class="badge-volt">{{ $u[2] }}</span></td>
                                <td><span class="badge-{{ $u[3] === 'verified' ? 'solar' : 'grid' }}">{{ $u[3] }}</span></td>
                                <td>
                                    @if ($u[3] === 'pending')
                                        <button class="text-solar-600 hover:text-solar-700 text-xs font-semibold">Approve</button>
                                    @else
                                        <button class="text-grid-500 hover:text-grid-700 text-xs">Detail</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-voltshare.section>
    </div>
</x-app-layout>
