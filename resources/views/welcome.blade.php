<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VoltShare — Jual Beli Listrik Surya Antar Tetangga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-grid-900 bg-grid-50">
    @include('partials.navigation')

    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-volt-50 via-white to-solar-50"></div>
        <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-volt-300/40 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-solar-300/30 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="badge-volt mb-4">⚡ Platform P2P Energy Trading Pertama di Indonesia</span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-grid-900">
                    Jual surplus listrik surya, <span class="text-volt-600">tanpa kabel baru.</span>
                </h1>
                <p class="mt-6 text-lg text-grid-600 max-w-xl">
                    VoltShare hubungkan pemilik panel surya dengan tetangga &amp; UMKM lewat jaringan PLN existing.
                    Tercatat di Immutable Ledger, dibayar pakai QRIS, transparan dari hulu ke hilir.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn-primary px-6 py-3 text-base">Mulai Jual kWh</a>
                    <a href="{{ route('marketplace.index') }}" class="btn-outline px-6 py-3 text-base">Lihat Marketplace</a>
                </div>
                <div class="mt-10 grid grid-cols-3 gap-6 max-w-md">
                    <div>
                        <div class="text-2xl font-bold text-grid-900">3%</div>
                        <div class="text-xs text-grid-500">Platform fee</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-grid-900">Rp 200</div>
                        <div class="text-xs text-grid-500">Toll fee / kWh</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-grid-900">SHA-256</div>
                        <div class="text-xs text-grid-500">Chained ledger</div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="card-pad relative">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="stat-label">Live Trading Board</p>
                            <p class="text-xs text-grid-500 mt-0.5">Update tiap 60 detik</p>
                        </div>
                        <span class="badge-solar"><span class="h-2 w-2 rounded-full bg-solar-500 animate-pulse"></span> aktif</span>
                    </div>

                    @foreach ([
                        ['name' => 'Budi S.',   'loc' => 'Bandung Wetan', 'kwh' => '32.5', 'price' => '1.050'],
                        ['name' => 'Sari D.',   'loc' => 'Cibeunying',    'kwh' => '18.0', 'price' => '1.100'],
                        ['name' => 'UMKM Tani', 'loc' => 'Lembang',       'kwh' => '64.0', 'price' => '950'],
                    ] as $row)
                        <div class="flex items-center justify-between py-3 border-t border-grid-100 first:border-0">
                            <div class="flex items-center gap-3">
                                <span class="h-9 w-9 rounded-lg bg-gradient-to-br from-volt-300 to-volt-500 flex items-center justify-center font-bold text-grid-900">
                                    {{ substr($row['name'], 0, 1) }}
                                </span>
                                <div>
                                    <p class="text-sm font-semibold">{{ $row['name'] }}</p>
                                    <p class="text-xs text-grid-500">{{ $row['loc'] }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-grid-900">{{ $row['kwh'] }} kWh</p>
                                <p class="text-xs text-solar-600 font-medium">Rp {{ $row['price'] }}/kWh</p>
                            </div>
                        </div>
                    @endforeach

                    <a href="{{ route('marketplace.index') }}" class="mt-4 block text-center text-sm font-semibold text-volt-700 hover:text-volt-600">
                        Buka semua listing →
                    </a>
                </div>

                <div class="absolute -top-6 -right-6 card-pad w-48 hidden sm:block rotate-3">
                    <p class="stat-label">Hemat bulan ini</p>
                    <p class="stat-value text-solar-600">Rp 184k</p>
                    <p class="text-xs text-grid-500 mt-1">vs tarif PLN 1.444/kWh</p>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-center">Cara Kerja VoltShare</h2>
        <p class="text-center text-grid-600 mt-2">Empat langkah sederhana, energi mengalir lewat grid PLN.</p>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['1','Smart Meter','Surplus kWh otomatis tercatat dari Smart Meter EXIM ke wallet digital.'],
                ['2','Listing','Prosumer pasang harga &amp; jumlah kWh yang dijual di marketplace.'],
                ['3','Beli &amp; Bayar','Consumer pilih listing, bayar via QRIS / VA, dana masuk escrow.'],
                ['4','Settlement','Daya tersalur via grid PLN, ledger tercatat, dana cair ke Prosumer.'],
            ] as [$n, $title, $desc])
                <div class="card-pad">
                    <span class="inline-flex h-10 w-10 rounded-xl bg-volt-100 text-volt-700 font-bold items-center justify-center">{{ $n }}</span>
                    <h3 class="mt-4 font-semibold text-grid-900">{!! $title !!}</h3>
                    <p class="mt-1 text-sm text-grid-600">{!! $desc !!}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-grid-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid lg:grid-cols-3 gap-10 items-center">
            <div class="lg:col-span-2">
                <h2 class="text-3xl font-bold">Siap jadi bagian dari grid masa depan?</h2>
                <p class="mt-3 text-grid-300 max-w-2xl">
                    Daftar gratis hari ini. Verifikasi KTP &amp; nomor meter selesai dalam 1×24 jam.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 lg:justify-end">
                <a href="{{ route('register') }}" class="btn-primary px-6 py-3">Daftar Sekarang</a>
                <a href="{{ route('marketplace.index') }}" class="btn-outline px-6 py-3 bg-transparent border-grid-700 text-white hover:bg-grid-800">Jelajah Marketplace</a>
            </div>
        </div>
    </section>

    @include('partials.footer')
</body>
</html>
