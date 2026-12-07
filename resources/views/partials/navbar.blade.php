<nav class="nav" aria-label="Menu utama">
    <div class="nav-bar">
        {{-- Logo: admin ke kelola produk, pengunjung ke home --}}
        <a class="brand" href="{{ auth()->check() ? route('admin.products.index') : route('home') }}">Kal-Chi</a>

        <button class="burger" id="burger" type="button"
                aria-expanded="false" aria-controls="menu" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="menu" id="menu">
            @auth
                {{-- ===== Menu ADMIN (sudah login) ===== --}}
                <a class="pill {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                   href="{{ route('admin.products.index') }}">Kelola Produk</a>

                <form class="nav-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="pill shop" type="submit">Logout</button>
                </form>
            @else
                {{-- ===== Menu PENGUNJUNG (guest / belum login) ===== --}}
                <a class="pill {{ request()->routeIs('home') ? 'active' : '' }}"
                   href="{{ route('home') }}">Home</a>

                <a class="pill {{ request()->routeIs('pages.product') ? 'active' : '' }}"
                   href="{{ route('pages.product') }}">Product</a>

                <a class="pill {{ request()->routeIs('pages.founder') ? 'active' : '' }}"
                   href="{{ route('pages.founder') }}">Founder</a>

                <a class="pill shop" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>