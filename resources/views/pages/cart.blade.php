@extends('layouts.app')

@section('title', 'Cart - GlowCraft')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Dancing+Script:wght@700&family=Pacifico&family=Orbitron:wght@400;700;900&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --line: rgba(255,255,255,.14); --text: #f8fbff; --muted: #b4aee8; --cyan: #00f5ff; --green: #39ff14; --pink: #ff00e6; --surface: rgba(12,10,24,.86); }
    body { min-height: 100vh; background: radial-gradient(circle at 12% 12%, rgba(0,245,255,.18), transparent 27%), radial-gradient(circle at 86% 9%, rgba(255,0,230,.16), transparent 28%), linear-gradient(145deg, #030208 0%, #10071f 48%, #020106 100%); color: var(--text); font-family: Rajdhani, Arial, sans-serif; overflow-x: hidden; }
    button { cursor: pointer; font: inherit; }
    .cursor-glow { position: fixed; width: 1px; height: 1px; pointer-events: none; }

    .navbar { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid var(--line); background: rgba(6,7,10,.78); backdrop-filter: blur(18px); }
    .nav-container { min-height: 84px; display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 16px clamp(18px, 4vw, 52px); }
    .nav-logo, .footer-logo { display: flex; align-items: center; gap: 12px; color: var(--text); text-decoration: none; white-space: nowrap; }
    .logo-icon { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid rgba(17,232,255,.45); border-radius: 12px; background: linear-gradient(135deg, rgba(0,245,255,.2), rgba(255,0,230,.18)); color: var(--cyan); font-weight: 900; }
    .logo-text-wrap { display: grid; gap: 3px; }
    .logo-main { font-size: 20px; font-weight: 900; line-height: 1; }
    .logo-sub { color: var(--muted); font-size: 12px; font-weight: 700; }
    .nav-links { display: flex; align-items: center; justify-content: center; flex: 1; gap: 8px; list-style: none; }
    .nav-links a { display: inline-flex; align-items: center; min-height: 40px; padding: 0 14px; border-radius: 999px; color: #dce5f4; text-decoration: none; font-size: 14px; font-weight: 800; white-space: nowrap; }
    .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,.08); color: #fff; }
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-cta, .btn-primary { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 18px; border: 0; border-radius: 8px; background: linear-gradient(135deg, var(--green), var(--cyan), var(--pink)); color: #030208; font-size: 14px; font-weight: 900; text-decoration: none; }
    .nav-cart, .hamburger { position: relative; width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 12px; background: rgba(255,255,255,.04); color: #fff; }
    .nav-cart > span:first-child { font-size: 11px; font-weight: 900; }
    .cart-count { position: absolute; top: -7px; right: -7px; min-width: 21px; height: 21px; display: grid; place-items: center; border-radius: 999px; background: var(--green); color: #00160d; font-size: 11px; font-weight: 900; }
    .hamburger { display: none; }

    .cart-page { padding: clamp(42px, 6vw, 78px) 0; }
    .cart-container { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
    .cart-header { max-width: 740px; margin-bottom: 28px; }
    .section-eyebrow { display: inline-flex; margin-bottom: 14px; padding: 8px 11px; border: 1px solid rgba(57,255,20,.34); border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 12px; font-weight: 900; text-transform: uppercase; }
    .cart-title { font-size: clamp(38px, 6vw, 70px); line-height: .98; font-weight: 900; }
    .cart-sub { margin-top: 12px; color: var(--muted); font-size: 18px; line-height: 1.55; font-weight: 700; }
    .alert-success { margin-bottom: 16px; padding: 14px 16px; border: 1px solid rgba(57,255,20,.4); border-radius: 8px; background: rgba(57,255,20,.1); color: var(--green); font-weight: 900; }
    .cart-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 20px; align-items: start; }
    .cart-list, .cart-summary, .empty-cart { border: 1px solid var(--line); border-radius: 8px; background: var(--surface); box-shadow: 0 26px 70px rgba(0,0,0,.42), 0 0 38px rgba(0,245,255,.08); }
    .cart-list { display: grid; gap: 0; overflow: hidden; }
    .cart-item { display: grid; grid-template-columns: 180px minmax(0, 1fr) auto; gap: 16px; padding: 16px; border-bottom: 1px solid var(--line); align-items: center; }
    .cart-item:last-child { border-bottom: 0; }
    .cart-preview { min-height: 110px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 8px; background: radial-gradient(circle at center, rgba(0,245,255,.12), #0d0820); }
    .cart-sign-text { max-width: 100%; padding: 10px; font-size: 32px; line-height: 1; text-align: center; word-break: break-word; text-shadow: 0 0 14px currentColor, 0 0 38px currentColor; }
    .cart-item-index { display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 999px; background: rgba(0,245,255,.16); color: #00f5ff; font-size: 0.85rem; font-weight: 900; margin-right: 10px; }
    .cart-item-title { color: #fff; font-size: 22px; font-weight: 900; }
    .cart-item-meta { margin-top: 6px; color: var(--muted); font-size: 14px; font-weight: 700; }
    .cart-item-price { color: var(--cyan); font-size: 24px; font-weight: 900; white-space: nowrap; }
    .remove-btn, .clear-btn { min-height: 38px; padding: 0 12px; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.045); color: #fff; font-weight: 900; }
    .remove-btn { margin-top: 10px; }
    .cart-summary { padding: 18px; position: sticky; top: 104px; }
    .summary-title { color: #fff; font-size: 24px; font-weight: 900; }
    .summary-row { display: flex; justify-content: space-between; gap: 16px; margin-top: 14px; color: var(--muted); font-weight: 800; }
    .summary-total { display: flex; justify-content: space-between; gap: 16px; margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--line); color: #fff; font-size: 22px; font-weight: 900; }
    .summary-total span:last-child { color: var(--cyan); }
    .summary-actions { display: grid; gap: 10px; margin-top: 18px; }
    .empty-cart { padding: 34px; text-align: center; }
    .empty-cart h2 { font-size: 32px; font-weight: 900; }
    .empty-cart p { margin-top: 8px; color: var(--muted); font-weight: 700; }
    .empty-cart .btn-primary { margin-top: 18px; }

    .footer { border-top: 1px solid var(--line); background: rgba(3,2,8,.92); }
    .footer-container { max-width: 1220px; margin: 0 auto; padding: 42px clamp(16px, 4vw, 34px) 24px; }
    .footer-top { display: grid; grid-template-columns: minmax(240px, 1.35fr) repeat(3, minmax(150px, .75fr)); gap: clamp(24px, 4vw, 44px); }
    .footer-logo span { font-size: 24px; font-weight: 900; }
    .footer-tagline, .footer-col a, .footer-contact-list li, .footer-bottom { color: var(--muted); font-size: 14px; font-weight: 700; }
    .footer-tagline { max-width: 360px; margin-top: 14px; line-height: 1.6; }
    .footer-socials { display: flex; gap: 10px; margin-top: 18px; }
    .social-btn { width: 40px; height: 40px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.045); text-decoration: none; }
    .footer-col-title { margin-bottom: 14px; color: #fff; font-size: 15px; font-weight: 900; }
    .footer-col ul { display: grid; gap: 10px; list-style: none; }
    .footer-col a, .footer-bottom-links a { text-decoration: none; color: var(--muted); }
    .footer-bottom { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-top: 34px; padding-top: 20px; border-top: 1px solid var(--line); }
    .footer-bottom-links { display: flex; gap: 16px; flex-wrap: wrap; }

    @media (max-width: 900px) { .cart-layout { grid-template-columns: 1fr; } .cart-summary { position: static; } .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .logo-sub, .nav-cta { display: none; } .cart-item { grid-template-columns: 1fr; } .footer-top { grid-template-columns: 1fr; } .footer-bottom { align-items: flex-start; flex-direction: column; } }
</style>
@endpush

@section('content')
<section class="cart-page">
    <div class="cart-container">
        <div class="cart-header">
            <div class="section-eyebrow">Your Cart</div>
            <h1 class="cart-title">Saved Glow Designs</h1>
            <p class="cart-sub">Review your custom signs before checkout.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        @if(count($cart))
            <div class="cart-layout">
                <div class="cart-list">
                    @foreach($cart as $item)
                        <article class="cart-item">
                            <div class="cart-preview">
                                <div class="cart-sign-text" style="font-family:'{{ $item['font'] }}', cursive; color:{{ $item['color'] }}">
                                    {{ $item['sign_text'] }}
                                </div>
                            </div>
                            <div>
                                <div style="display:flex; align-items:center; gap:8px; margin-bottom:0.5rem;">
                                    <span class="cart-item-index">{{ $loop->iteration }}</span>
                                    <h2 class="cart-item-title">{{ $item['sign_text'] }}</h2>
                                </div>
                                <p class="cart-item-meta">Font: {{ $item['font'] }} · Size: {{ ucfirst($item['size']) }} · Color: {{ $item['color'] }}</p>
                                <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="remove-btn" type="submit">Remove</button>
                                </form>
                            </div>
                            <div class="cart-item-price">₹{{ number_format($item['price']) }}</div>
                        </article>
                    @endforeach
                </div>

                <aside class="cart-summary">
                    <h2 class="summary-title">Order Summary</h2>
                    <div class="summary-row">
                        <span>Items</span>
                        <span>{{ count($cart) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span>₹{{ number_format($total) }}</span>
                    </div>
                    <div class="summary-actions">
                        <a href="{{ route('customize') }}" class="btn-primary">Add Another Sign</a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="clear-btn" type="submit">Clear Cart</button>
                        </form>
                    </div>
                </aside>
            </div>
        @else
            <div class="empty-cart">
                <h2>Your cart is empty</h2>
                <p>Start in the design studio and create your first custom sign.</p>
                <a href="{{ route('customize') }}" class="btn-primary">Design Your Sign</a>
            </div>
        @endif
    </div>
</section>
@endsection
