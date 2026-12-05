<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="bg-brand-black text-white text-xs py-2">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Livraison partout au Mali
            </div>
            <div class="flex items-center gap-4">
                <span>+223 83 68 03 19</span>
                <span class="hidden sm:inline">Livraison rapide</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">
            <span class="text-brand-black">UNIVERS</span> <span class="text-brand-green">DS</span>
        </a>

        <nav class="hidden md:flex items-center gap-6 font-medium text-brand-black">
            <a href="{{ route('home') }}" class="hover:text-brand-green transition">Accueil</a>
            <a href="{{ route('products.index') }}" class="hover:text-brand-green transition">Boutique</a>
            <a href="#" class="hover:text-brand-green transition">Contact</a>
        </nav>

        <div class="flex-1 max-w-md hidden lg:block">
            <form action="{{ route('products.index') }}" method="GET" class="relative flex">
                <input type="text" name="search" placeholder="Que cherchez-vous ?" class="w-full rounded-l-lg border-gray-300 focus:border-brand-green focus:ring-brand-green">
                <button type="submit" class="bg-brand-green hover:bg-brand-green-hover text-white px-6 rounded-r-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('cart.index') }}" class="bg-brand-black hover:bg-gray-800 text-white px-5 py-2 rounded-full flex items-center gap-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Panier <span class="bg-brand-green text-xs px-2 py-0.5 rounded-full">{{ count((array) session('cart', [])) }}</span>
            </a>
        </div>
    </div>
</header>