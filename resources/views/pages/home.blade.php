@extends('layouts.app')
@section('title', 'GlowCraft - LED Sign Board Studio')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@400;700;900&family=Dancing+Script:wght@700&family=Pacifico&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --line: rgba(255,255,255,.14); --text: #f8fbff; --muted: #b4aee8; --cyan: #00f5ff; --green: #39ff14; --pink: #ff00e6; --surface: rgba(12,10,24,.86); --amber: #fff200; }
    body { min-height: 100vh; background: radial-gradient(circle at 12% 12%, rgba(0,245,255,.18), transparent 27%), radial-gradient(circle at 86% 9%, rgba(255,0,230,.16), transparent 28%), linear-gradient(145deg, #030208 0%, #10071f 48%, #020106 100%); color: var(--text); font-family: Rajdhani, Arial, sans-serif; overflow-x: hidden; }
    button { cursor: pointer; font: inherit; }
    .cursor-glow { position: fixed; width: 1px; height: 1px; pointer-events: none; }

    .navbar { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid var(--line); background: rgba(6,7,10,.78); backdrop-filter: blur(18px); }
    .nav-container { min-height: 84px; display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 16px clamp(18px, 4vw, 52px); }
    .nav-logo, .footer-logo { display: flex; align-items: center; gap: 12px; color: var(--text); text-decoration: none; white-space: nowrap; }
    .logo-icon { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid rgba(17,232,255,.45); border-radius: 12px; background: linear-gradient(135deg, rgba(0,245,255,.2), rgba(255,0,230,.18)); color: var(--cyan); font-weight: 900; box-shadow: 0 0 18px rgba(0,245,255,.34); }
    .logo-text-wrap { display: grid; gap: 3px; }
    .logo-main { font-size: 20px; font-weight: 900; line-height: 1; }
    .logo-sub { color: var(--muted); font-size: 12px; font-weight: 700; }
    .nav-links { display: flex; align-items: center; justify-content: center; flex: 1; gap: 8px; list-style: none; }
    .nav-links a { display: inline-flex; align-items: center; min-height: 40px; padding: 0 14px; border-radius: 999px; color: #dce5f4; text-decoration: none; font-size: 14px; font-weight: 800; white-space: nowrap; }
    .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,.08); color: #fff; box-shadow: 0 0 18px rgba(0,245,255,.14); }
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-cta, .btn-primary { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 18px; border: 0; border-radius: 8px; background: linear-gradient(135deg, var(--green), var(--cyan), var(--pink)); color: #030208; font-size: 14px; font-weight: 900; text-decoration: none; box-shadow: 0 0 22px rgba(0,245,255,.2), 0 16px 34px rgba(255,0,230,.15); }
    .btn-outline { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 18px; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.04); color: #fff; font-weight: 900; text-decoration: none; }
    .nav-cart, .hamburger { position: relative; width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 12px; background: rgba(255,255,255,.04); color: #fff; }
    .nav-cart > span:first-child { font-size: 11px; font-weight: 900; }
    .cart-count { position: absolute; top: -7px; right: -7px; min-width: 21px; height: 21px; display: grid; place-items: center; border-radius: 999px; background: var(--green); color: #00160d; font-size: 11px; font-weight: 900; }
    .hamburger { display: none; gap: 4px; }
    .hamburger span { width: 18px; height: 2px; border-radius: 999px; background: currentColor; }

    .hero { position: relative; min-height: calc(100vh - 84px); display: grid; align-items: center; overflow: hidden; border-bottom: 1px solid var(--line); }
    .hero-bg-grid { position: absolute; inset: 0; background: repeating-linear-gradient(90deg, rgba(0,245,255,.08) 0 1px, transparent 1px 58px), repeating-linear-gradient(0deg, rgba(255,0,230,.055) 0 1px, transparent 1px 58px); mask-image: linear-gradient(180deg, rgba(0,0,0,.9), transparent 92%); }
    .hero-orb { display: none; }
    .hero-container, .section-container, .cta-band-container, .newsletter-container { width: min(1220px, calc(100% - 32px)); margin: 0 auto; }
    .hero-container { position: relative; z-index: 1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(360px, .9fr); gap: clamp(34px, 6vw, 80px); padding: clamp(48px, 7vw, 90px) 0; }
    .hero-badge, .section-eyebrow { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 16px; padding: 8px 11px; border: 1px solid rgba(57,255,20,.34); border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 12px; font-weight: 900; text-transform: uppercase; }
    .badge-dot { width: 9px; height: 9px; border-radius: 999px; background: var(--green); box-shadow: 0 0 16px var(--green); }
    .hero-title { max-width: 680px; font-size: clamp(58px, 9vw, 118px); line-height: .9; font-weight: 900; }
    .hero-glow-text, .cta-band-title span { color: var(--cyan); text-shadow: 0 0 12px var(--cyan), 0 0 52px rgba(0,245,255,.65); }
    .hero-desc, .section-sub, .cta-band-sub, .newsletter-sub { color: var(--muted); line-height: 1.65; font-weight: 700; }
    .hero-desc { max-width: 600px; margin-top: 22px; font-size: clamp(16px, 1.6vw, 19px); }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 30px; }
    .hero-stats { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; margin-top: 34px; }
    .hstat { display: grid; gap: 4px; }
    .hstat-n { color: #fff; font-size: 24px; font-weight: 900; }
    .hstat-l { color: var(--muted); font-size: 12px; font-weight: 800; text-transform: uppercase; }
    .hstat-div { width: 1px; height: 38px; background: var(--line); }
    .sign-showcase { padding: 18px; border: 1px solid var(--line); border-radius: 8px; background: var(--surface); box-shadow: 0 26px 70px rgba(0,0,0,.42), 0 0 38px rgba(0,245,255,.08); }
    .showcase-frame, .cta-sign-frame { position: relative; min-height: 390px; display: grid; place-items: center; border: 1px solid rgba(0,245,255,.35); border-radius: 8px; background: radial-gradient(circle at center, rgba(0,245,255,.13), transparent 58%), linear-gradient(135deg, #150b2c, #030208); overflow: hidden; }
    .showcase-frame:before, .cta-sign-frame:before { content: ""; position: absolute; inset: 0; background: repeating-linear-gradient(90deg, rgba(0,245,255,.08) 0 1px, transparent 1px 48px), repeating-linear-gradient(0deg, rgba(255,0,230,.055) 0 1px, transparent 1px 48px); }
    .showcase-glow-ring { position: absolute; width: 74%; aspect-ratio: 1.65; border: 1px solid #00f5c8; border-radius: 8px; box-shadow: 0 0 28px rgba(0,245,200,.34); }
    .showcase-text, .cta-sign-text { position: relative; z-index: 1; font-size: clamp(64px, 8vw, 96px); line-height: 1; text-shadow: 0 0 10px currentColor, 0 0 30px currentColor, 0 0 70px currentColor; transition: color .25s ease, opacity .25s ease, text-shadow .25s ease; }
    .showcase-controls { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 14px; }
    .sc-btn { min-height: 42px; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.04); color: #fff; font-weight: 900; }
    .sc-btn.active { border-color: transparent; background: linear-gradient(135deg, var(--cyan), var(--pink)); }
    .marquee-strip { border-block: 1px solid var(--line); background: rgba(0,0,0,.25); overflow: hidden; }
    .marquee-inner { width: max-content; display: flex; gap: 32px; padding: 15px 0; animation: marquee 28s linear infinite; }
    .marquee-item { color: #dce5f4; font-size: 13px; font-weight: 900; text-transform: uppercase; white-space: nowrap; }
    @keyframes marquee { to { transform: translateX(-50%); } }
    section:not(.hero) { padding: clamp(54px, 7vw, 88px) 0; }
    .section-header { max-width: 700px; margin: 0 auto 34px; text-align: center; }
    .section-title, .cta-band-title, .newsletter-title { font-size: clamp(34px, 5vw, 58px); line-height: 1; font-weight: 900; }
    .section-sub, .cta-band-sub, .newsletter-sub { margin-top: 12px; }
    .features-grid, .products-grid, .testi-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .feature-card, .product-card, .testi-card, .step-card { border: 1px solid var(--line); border-radius: 8px; background: var(--surface); box-shadow: 0 20px 54px rgba(0,0,0,.28); }
    .feature-card, .testi-card, .step-card { padding: 22px; }
    .feature-icon { font-size: 28px; }
    .feature-title, .product-name, .step-title { margin-top: 12px; color: #fff; font-size: 19px; font-weight: 900; }
    .feature-desc, .product-size, .step-desc, .testi-quote { margin-top: 8px; color: var(--muted); line-height: 1.55; font-size: 14px; font-weight: 700; }
    .product-card { overflow: hidden; }
    .product-preview { min-height: 250px; display: grid; place-items: center; }
    .product-sign-text { font-size: 58px; line-height: 1; text-align: center; }
    .product-info { padding: 18px; }
    .product-badge { display: inline-flex; padding: 6px 9px; border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 11px; font-weight: 900; }
    .product-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; }
    .product-price { color: var(--cyan); font-size: 22px; font-weight: 900; }
    .add-cart-btn { min-height: 40px; padding: 0 14px; border: 0; border-radius: 8px; background: #fff; color: #030208; font-weight: 900; }
    .section-cta { display: flex; justify-content: center; margin-top: 30px; }
    .cta-band { border-block: 1px solid var(--line); background: rgba(0,0,0,.24); }
    .cta-band-container { display: grid; grid-template-columns: minmax(0, 1fr) minmax(320px, .75fr); gap: clamp(28px, 5vw, 64px); align-items: center; }
    .cta-band-left .btn-primary { margin-top: 24px; }
    .cta-sign-frame { min-height: 280px; }
    .cta-sign-text { font-size: clamp(46px, 6vw, 74px); }
    .steps-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    .step-num { color: var(--cyan); font-size: 32px; font-weight: 900; }
    .step-connector { height: 1px; margin: 18px 0; background: var(--line); }
    .testi-stars { color: var(--amber); font-weight: 900; }
    .testi-author { display: flex; align-items: center; gap: 12px; margin-top: 18px; }
    .testi-avatar { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 999px; color: #030208; font-weight: 900; }
    .testi-name { color: #fff; font-weight: 900; }
    .testi-role { color: var(--muted); font-size: 12px; font-weight: 800; }
    .newsletter-container { padding: 34px; border: 1px solid var(--line); border-radius: 8px; background: linear-gradient(135deg, rgba(0,245,255,.08), rgba(255,0,230,.08)); text-align: center; }
    .newsletter-icon { font-size: 34px; }
    .newsletter-form { display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 10px; max-width: 620px; margin: 22px auto 0; }
    .newsletter-input { min-height: 50px; padding: 0 16px; border: 1px solid var(--line); border-radius: 8px; outline: 0; background: rgba(0,0,0,.28); color: #fff; font-weight: 800; }

    .footer { border-top: 1px solid var(--line); background: rgba(3,2,8,.92); overflow: hidden; }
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

    @media (max-width: 1050px) { .nav-container { flex-wrap: wrap; } .nav-links { order: 3; width: 100%; justify-content: flex-start; overflow-x: auto; } .hero-container, .cta-band-container { grid-template-columns: 1fr; } .features-grid, .products-grid, .testi-grid, .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); } .steps-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 640px) { .logo-sub, .nav-cta { display: none; } .hamburger { display: grid; } .hero { min-height: auto; } .hero-title { font-size: 56px; } .showcase-frame { min-height: 300px; } .showcase-controls, .features-grid, .products-grid, .testi-grid, .steps-grid, .newsletter-form, .footer-top { grid-template-columns: 1fr; } .hero-stats, .product-footer, .footer-bottom { align-items: flex-start; flex-direction: column; } .hstat-div { display: none; } }
</style>
@endpush

@section('content')
<section class="hero">
    <div class="hero-bg-grid"></div>
    <div class="hero-container">
        <div class="hero-left">
            <div class="hero-badge"><span class="badge-dot"></span> Made to Order · Ships in 5-7 Days</div>
            <h1 class="hero-title">Light Up<br>Your <span class="hero-glow-text" data-text="World">World</span></h1>
            <p class="hero-desc">Custom LED neon signs crafted for businesses, weddings, events & home decor. Your vision. Our craft. Unforgettable glow.</p>
            <div class="hero-actions">
                <a href="{{ route('customize') }}" class="btn-primary">Design Your Sign</a>
                <a href="{{ route('gallery') }}" class="btn-outline">View Gallery ↗</a>
            </div>
            <div class="hero-stats">
                <div class="hstat"><span class="hstat-n">5000+</span><span class="hstat-l">Signs Delivered</span></div>
                <div class="hstat-div"></div>
                <div class="hstat"><span class="hstat-n">4.9★</span><span class="hstat-l">Customer Rating</span></div>
                <div class="hstat-div"></div>
                <div class="hstat"><span class="hstat-n">2 Yr</span><span class="hstat-l">Warranty</span></div>
            </div>
        </div>
        <div class="hero-right">
            <div class="sign-showcase">
                <div class="showcase-frame">
                    <div class="showcase-glow-ring"></div>
                    <div class="showcase-text" id="heroSignText" style="font-family:'Dancing Script',cursive;color:#00f5c8">Open</div>
                </div>
                <div class="showcase-controls">
                    <button class="sc-btn active" data-text="Open" data-font="Dancing Script" data-color="#00f5c8">Open</button>
                    <button class="sc-btn" data-text="BAR" data-font="Orbitron" data-color="#ff4bc8">Bar</button>
                    <button class="sc-btn" data-text="Love" data-font="Pacifico" data-color="#ffd700">Love</button>
                    <button class="sc-btn" data-text="CAFE" data-font="Bebas Neue" data-color="#00d4ff">Cafe</button>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="marquee-strip">
    <div class="marquee-inner">
        @foreach(['Wedding Signs','Business Logo','Home Decor','Event Banners','Restaurant Signs','Shop Front','Hotel Name','Salon Branding','Gym Signs','Birthday Signs','Wedding Signs','Business Logo','Home Decor','Event Banners','Restaurant Signs','Shop Front','Hotel Name','Salon Branding','Gym Signs','Birthday Signs'] as $item)
            <span class="marquee-item">✦ {{ $item }}</span>
        @endforeach
    </div>
</div>

<section class="features reveal">
    <div class="section-container">
        <div class="features-grid">
            @foreach([
                ['⚡','LED Safe Glow','Energy-efficient LEDs with 50,000+ hour lifespan'],
                ['🔮','Acrylic Backing','Premium clear or frosted acrylic base, 5mm thick'],
                ['🎨','100+ Colors','Full spectrum glow - any color you can imagine'],
                ['📦','Free Shipping','Free delivery across India. Pan-India coverage'],
                ['🛠️','Custom Size','Any dimension from 6 inch to 10 feet wide'],
                ['✅','2 Year Warranty','Full replacement warranty on LED and structure'],
            ] as [$icon, $title, $desc])
            <div class="feature-card">
                <div class="feature-icon">{{ $icon }}</div>
                <h3 class="feature-title">{{ $title }}</h3>
                <p class="feature-desc">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bestsellers reveal">
    <div class="section-container">
        <div class="section-header">
            <div class="section-eyebrow">🔥 Best Sellers</div>
            <h2 class="section-title">Most Loved Signs</h2>
            <p class="section-sub">Handpicked favourites ordered by 1000s of happy customers</p>
        </div>

        <div class="products-grid">
            @foreach($bestSellers as $product)
            <div class="product-card reveal-item">
                <div class="product-preview" style="background: radial-gradient(ellipse at center, {{ $product['glow_bg'] }}, #0d0820)">
                    <div class="product-sign-text" style="font-family:'{{ $product['font'] }}',cursive; color:{{ $product['color'] }}; text-shadow: 0 0 20px {{ $product['color'] }}, 0 0 50px {{ $product['color'] }}">{{ $product['preview'] }}</div>
                </div>
                <div class="product-info">
                    <div class="product-badge">{{ $product['badge'] }}</div>
                    <h3 class="product-name">{{ $product['name'] }}</h3>
                    <p class="product-size">{{ $product['size'] }}</p>
                    <div class="product-footer">
                        <span class="product-price">₹{{ number_format($product['price']) }}</span>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="sign_text" value="{{ $product['preview'] }}">
                            <input type="hidden" name="font" value="{{ $product['font'] }}">
                            <input type="hidden" name="color" value="{{ $product['color'] }}">
                            <input type="hidden" name="size" value="{{ $product['size'] }}">
                            <input type="hidden" name="price" value="{{ $product['price'] }}">
                            <button type="submit" class="add-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="section-cta">
            <a href="{{ route('products') }}" class="btn-primary">View All Products →</a>
        </div>
    </div>
</section>

<section class="cta-band reveal">
    <div class="cta-band-container">
        <div class="cta-band-left">
            <h2 class="cta-band-title">Can't find what you need?<br><span>Build it yourself.</span></h2>
            <p class="cta-band-sub">Our live design tool lets you type any text, pick your font, glow color, and size - preview updates instantly.</p>
            <a href="{{ route('customize') }}" class="btn-primary">Open Design Studio →</a>
        </div>
        <div class="cta-band-preview">
            <div class="cta-sign-frame">
                <div class="cta-sign-text" id="ctaSignText" style="font-family:'Pacifico',cursive;color:#ff4bc8">Your Name</div>
            </div>
        </div>
    </div>
</section>

<section class="how-it-works reveal">
    <div class="section-container">
        <div class="section-header">
            <div class="section-eyebrow">Simple Process</div>
            <h2 class="section-title">How It Works</h2>
        </div>
        <div class="steps-grid">
            @foreach([
                ['01','Design','Type your text, pick font, color & size in our live studio'],
                ['02','Order','Place your order securely. We confirm within 2 hours'],
                ['03','Craft','Our artisans hand-build your sign with premium materials'],
                ['04','Deliver','Carefully packed & shipped to your door, pan India'],
            ] as [$num, $title, $desc])
            <div class="step-card">
                <div class="step-num">{{ $num }}</div>
                <div class="step-connector"></div>
                <h3 class="step-title">{{ $title }}</h3>
                <p class="step-desc">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="testimonials reveal">
    <div class="section-container">
        <div class="section-header">
            <div class="section-eyebrow">Customer Love</div>
            <h2 class="section-title">What They Say</h2>
        </div>
        <div class="testi-grid">
            @foreach($testimonials as $t)
            <div class="testi-card reveal-item">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-quote">"{{ $t['quote'] }}"</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:{{ $t['color'] }}">{{ $t['initials'] }}</div>
                    <div>
                        <div class="testi-name">{{ $t['name'] }}</div>
                        <div class="testi-role">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="newsletter reveal">
    <div class="newsletter-container">
        <div class="newsletter-icon">💡</div>
        <h2 class="newsletter-title">Get 10% Off Your First Order</h2>
        <p class="newsletter-sub">Subscribe for exclusive deals, new designs & neon inspiration.</p>
        <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST">
            @csrf
            <input type="email" name="email" class="newsletter-input" placeholder="Enter your email address" required>
            <button type="submit" class="btn-primary">Subscribe</button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.sc-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.sc-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const el = document.getElementById('heroSignText');
        el.style.fontFamily = `'${btn.dataset.font}', cursive`;
        el.style.color = btn.dataset.color;
        el.style.textShadow = `0 0 10px ${btn.dataset.color}, 0 0 30px ${btn.dataset.color}, 0 0 70px ${btn.dataset.color}`;
        el.textContent = btn.dataset.text;
        document.querySelector('.showcase-glow-ring').style.borderColor = btn.dataset.color;
    });
});

const ctaTexts = ['Your Name','OPEN','Coffee','Good Vibes','BAR','Love'];
const ctaColors = ['#ff4bc8','#00f5c8','#ffd700','#7b61ff','#00d4ff','#ff4bc8'];
let ctaIdx = 0;
setInterval(() => {
    ctaIdx = (ctaIdx + 1) % ctaTexts.length;
    const el = document.getElementById('ctaSignText');
    el.style.opacity = '0';
    setTimeout(() => {
        el.textContent = ctaTexts[ctaIdx];
        el.style.color = ctaColors[ctaIdx];
        el.style.textShadow = `0 0 20px ${ctaColors[ctaIdx]}, 0 0 50px ${ctaColors[ctaIdx]}`;
        el.style.opacity = '1';
    }, 300);
}, 2000);

document.querySelectorAll('.add-cart-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const cartCount = document.getElementById('cartCount');
        let count = parseInt(cartCount.textContent) || 0;
        cartCount.textContent = count + 1;
        this.textContent = '✓ Added!';
        setTimeout(() => this.textContent = 'Add to Cart', 2000);
    });
});
</script>
@endpush
