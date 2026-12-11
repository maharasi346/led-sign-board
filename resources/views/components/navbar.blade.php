<nav class="navbar" id="navbar">
    <div class="nav-container">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="nav-logo">
            <div class="logo-icon">LED</div>
            <div class="logo-text-wrap">
                <span class="logo-main">GlowCraft</span>
                <span class="logo-sub">Custom Neon Studio</span>
            </div>
        </a>

        {{-- LINKS --}}
        <ul class="nav-links" id="navLinks">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('products') }}" class="{{ request()->routeIs('products') ? 'active' : '' }}">Products</a></li>
            <li><a href="{{ route('customize') }}" class="{{ request()->routeIs('customize') ? 'active' : '' }}">Customize</a></li>
            <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>

        {{-- ACTIONS --}}
        <div class="nav-actions">
            <a href="{{ route('customize') }}" class="nav-cta">Design Now</a>
            <button class="nav-cart" type="button" onclick="window.location='{{ route('cart') }}'" aria-label="Cart">
                <span aria-hidden="true">Cart</span>
                <span class="cart-count" id="cartCount">{{ count(session('cart', [])) }}</span>
            </button>
            <button class="hamburger" id="hamburger" type="button" aria-label="Menu" aria-controls="navLinks" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>

    </div>
</nav>
