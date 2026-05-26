<footer class="border-t border-grid-200 bg-white mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <x-voltshare.brand />
        <p class="text-xs text-grid-500">
            &copy; {{ date('Y') }} VoltShare. Membangun ekosistem energi terbarukan bersama PLN &amp; masyarakat.
        </p>
        <div class="flex items-center gap-4 text-xs text-grid-500">
            <a href="{{ route('marketplace.index') }}" class="hover:text-grid-900">Marketplace</a>
            <span class="text-grid-300">•</span>
            <span>SDG 7 · 9 · 17</span>
        </div>
    </div>
</footer>
