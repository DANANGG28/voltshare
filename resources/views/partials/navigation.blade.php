@php
    $user = auth()->user();
    $role = $user?->role;
    $roleValue = $role instanceof \BackedEnum ? $role->value : $role;
    $links = match ($roleValue) {
        'prosumer' => [
            ['route' => 'prosumer.dashboard',      'label' => 'Dashboard'],
            ['route' => 'prosumer.listings.index', 'label' => 'Listing Saya'],
            ['route' => 'marketplace.index',       'label' => 'Marketplace'],
        ],
        'consumer' => [
            ['route' => 'consumer.dashboard',    'label' => 'Dashboard'],
            ['route' => 'marketplace.index',     'label' => 'Marketplace'],
            ['route' => 'consumer.orders.index', 'label' => 'Order Saya'],
        ],
        'admin' => [
            ['route' => 'admin.dashboard',         'label' => 'Dashboard'],
            ['route' => 'admin.users.index',       'label' => 'Pengguna'],
            ['route' => 'admin.settlements.index', 'label' => 'Settlement'],
        ],
        default => [
            ['route' => 'home',              'label' => 'Beranda'],
            ['route' => 'marketplace.index', 'label' => 'Marketplace'],
        ],
    };
@endphp

<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur border-b border-grid-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <x-voltshare.brand />
                <div class="hidden md:flex items-center gap-1">
                    @foreach ($links as $link)
                        @php $active = request()->routeIs($link['route']); @endphp
                        <a href="{{ route($link['route']) }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition
                                  {{ $active ? 'bg-grid-900 text-white' : 'text-grid-600 hover:text-grid-900 hover:bg-grid-100' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <span class="badge-volt">{{ ucfirst($roleValue ?? 'user') }}</span>
                    <div x-data="{ menu: false }" class="relative">
                        <button @click="menu = !menu" class="flex items-center gap-2 px-3 py-1.5 rounded-lg hover:bg-grid-100">
                            <span class="h-8 w-8 rounded-full bg-grid-900 text-volt-400 flex items-center justify-center text-sm font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                            <span class="text-sm font-medium">{{ $user->name }}</span>
                        </button>
                        <div x-show="menu" @click.outside="menu = false" x-cloak
                             class="absolute right-0 mt-2 w-48 card py-1">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-grid-50">Profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-grid-600 hover:text-grid-900">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar Gratis</a>
                @endauth
            </div>

            <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-grid-100">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="md:hidden border-t border-grid-200 px-4 py-3 space-y-1">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-grid-700 hover:bg-grid-100">
                {{ $link['label'] }}
            </a>
        @endforeach
        @auth
            <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-grid-200">
                @csrf
                <button class="w-full text-left px-3 py-2 text-sm text-rose-600">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 text-sm">Masuk</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 text-sm font-semibold text-volt-700">Daftar</a>
        @endauth
    </div>
</nav>
