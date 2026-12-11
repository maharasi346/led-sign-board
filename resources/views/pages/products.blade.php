@extends('layouts.app')

@section('title', 'Products - GlowCraft')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@400;700;900&family=Dancing+Script:wght@700&family=Pacifico&family=Satisfy&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --bg: #030208;
        --surface: rgba(12, 10, 24, .86);
        --line: rgba(255, 255, 255, .14);
        --text: #f8fbff;
        --muted: #b4aee8;
        --cyan: #00f5ff;
        --green: #39ff14;
        --pink: #ff00e6;
    }
    body {
        min-height: 100vh;
        background: radial-gradient(circle at 12% 12%, rgba(0,245,255,.18), transparent 27%), radial-gradient(circle at 86% 9%, rgba(255,0,230,.16), transparent 28%), linear-gradient(145deg, #030208 0%, #10071f 48%, #020106 100%);
        color: var(--text);
        font-family: Rajdhani, Arial, sans-serif;
        overflow-x: hidden;
    }
    button { cursor: pointer; font: inherit; }
    .cursor-glow { position: fixed; width: 1px; height: 1px; pointer-events: none; }
    .navbar { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid var(--line); background: rgba(6,7,10,.78); backdrop-filter: blur(18px); }
    .nav-container { min-height: 84px; display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 16px clamp(18px, 4vw, 52px); }
    .nav-logo, .footer-logo { display: flex; align-items: center; gap: 12px; color: var(--text); text-decoration: none; white-space: nowrap; }
    .logo-icon { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid rgba(17,232,255,.45); border-radius: 12px; background: linear-gradient(135deg, rgba(0,245,255,.2), rgba(255,0,230,.18)); box-shadow: 0 0 18px rgba(0,245,255,.34); color: var(--cyan); font-weight: 900; }
    .logo-text-wrap { display: grid; gap: 3px; }
    .logo-main { font-size: 20px; font-weight: 900; line-height: 1; }
    .logo-sub { color: var(--muted); font-size: 12px; font-weight: 700; }
    .nav-links { display: flex; align-items: center; justify-content: center; flex: 1; gap: 8px; list-style: none; }
    .nav-links a { display: inline-flex; align-items: center; min-height: 40px; padding: 0 14px; border-radius: 999px; color: #dce5f4; text-decoration: none; font-size: 14px; font-weight: 800; white-space: nowrap; }
    .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,.08); color: #fff; box-shadow: 0 0 18px rgba(0,245,255,.14); }
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-cta, .product-action { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 16px; border: 0; border-radius: 8px; background: linear-gradient(135deg, var(--green), var(--cyan), var(--pink)); color: #030208; font-size: 13px; font-weight: 900; text-decoration: none; }
    .nav-cart, .hamburger { position: relative; width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 12px; background: rgba(255,255,255,.04); color: #fff; }
    .nav-cart > span:first-child { font-size: 11px; font-weight: 900; }
    .cart-count { position: absolute; top: -7px; right: -7px; min-width: 21px; height: 21px; display: grid; place-items: center; border-radius: 999px; background: var(--green); color: #00160d; font-size: 11px; font-weight: 900; }
    .hamburger { display: none; gap: 4px; }
    .hamburger span { width: 18px; height: 2px; border-radius: 999px; background: currentColor; }

    .products-page { padding: clamp(42px, 6vw, 78px) 0; }
    .products-container { width: min(1220px, calc(100% - 32px)); margin: 0 auto; }
    .products-header { max-width: 760px; margin-bottom: 30px; }
    .section-eyebrow { display: inline-flex; margin-bottom: 14px; padding: 8px 11px; border: 1px solid rgba(57,255,20,.34); border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 12px; font-weight: 900; text-transform: uppercase; }
    .products-title { font-size: clamp(38px, 6vw, 70px); line-height: .95; font-weight: 900; }
    .products-sub { margin-top: 12px; color: var(--muted); font-size: 18px; line-height: 1.55; font-weight: 700; }
    .products-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    .product-card { border: 1px solid var(--line); border-radius: 8px; background: var(--surface); overflow: hidden; box-shadow: 0 20px 54px rgba(0,0,0,.28); }
    .product-preview { min-height: 220px; display: grid; place-items: center; padding: 20px; background: #0d0820; }
    .product-sign-text { max-width: 100%; font-size: 44px; line-height: 1; text-align: center; word-break: break-word; }
    .product-info { padding: 16px; }
    .product-badge { display: inline-flex; padding: 6px 9px; border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 11px; font-weight: 900; }
    .product-name { margin-top: 12px; color: #fff; font-size: 20px; font-weight: 900; }
    .product-meta { margin-top: 6px; color: var(--muted); font-size: 14px; font-weight: 700; }
    .product-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; }
    .product-price { color: var(--cyan); font-size: 22px; font-weight: 900; }

    .footer { position: relative; border-top: 1px solid var(--line); background: rgba(3,2,8,.92); overflow: hidden; }
    .footer-container { max-width: 1220px; margin: 0 auto; padding: 42px clamp(16px, 4vw, 34px) 24px; }
    .footer-top { display: grid; grid-template-columns: minmax(240px, 1.35fr) repeat(3, minmax(150px, .75fr)); gap: clamp(24px, 4vw, 44px); }
    .footer-logo span { font-size: 24px; font-weight: 900; }
    .footer-tagline, .footer-col a, .footer-contact-list li, .footer-bottom { color: var(--muted); font-size: 14px; font-weight: 700; }
    .footer-tagline { max-width: 360px; margin-top: 14px; line-height: 1.6; }
    .footer-socials { display: flex; gap: 10px; margin-top: 18px; }
    .social-btn { width: 40px; height: 40px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.045); text-decoration: none; }
    .footer-col-title { margin-bottom: 14px; color: #fff; font-size: 15px; font-weight: 900; }
    .footer-col ul { display: grid; gap: 10px; list-style: none; }
    .footer-col a { text-decoration: none; }
    .footer-bottom { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-top: 34px; padding-top: 20px; border-top: 1px solid var(--line); }
    .footer-bottom-links { display: flex; gap: 16px; flex-wrap: wrap; }
    .footer-bottom-links a { color: var(--muted); text-decoration: none; }

    @media (max-width: 1050px) {
        .nav-container { flex-wrap: wrap; }
        .nav-links { order: 3; width: 100%; justify-content: flex-start; overflow-x: auto; }
        .products-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .logo-sub, .nav-cta { display: none; }
        .hamburger { display: grid; }
        .products-grid, .footer-top { grid-template-columns: 1fr; }
        .footer-bottom { align-items: flex-start; flex-direction: column; }
    }
</style>
@endpush

@section('content')
<section class="products-page">
    <div class="products-container">
        <div class="products-header">
            <div class="section-eyebrow">GlowCraft Products</div>
            <h1 class="products-title">Ready-Made LED Sign Boards</h1>
            <p class="products-sub">Choose a popular design and customize it with your own text, color, and glow style.</p>
        </div>

        <div class="products-grid">
            @foreach($products as $product)
                <article class="product-card">
                    <div class="product-preview" style="background: radial-gradient(ellipse at center, {{ $product['glow_bg'] }}, #0d0820)">
                        <div class="product-sign-text"
                             style="font-family:'{{ $product['font'] }}', cursive; color:{{ $product['color'] }}; text-shadow:0 0 18px {{ $product['color'] }}, 0 0 48px {{ $product['color'] }}">
                            {{ $product['preview'] }}
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-badge">{{ $product['badge'] }}</div>
                        <h2 class="product-name">{{ $product['name'] }}</h2>
                        <p class="product-meta">{{ $product['size'] }} · {{ $product['material'] }} · {{ ucfirst(str_replace('-', ' ', $product['category'])) }}</p>
                        <div class="product-footer">
                            <span class="product-price">₹{{ number_format($product['price']) }}</span>
                            <a class="product-action" href="{{ route('products.show', $product['id']) }}">View</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
