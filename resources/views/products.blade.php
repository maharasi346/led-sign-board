@extends('layouts.app')
@section('title', 'Design Studio - GlowCraft')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@400;700;900&family=Dancing+Script:wght@700&family=Pacifico&family=Satisfy&family=Righteous&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --bg: #030208;
        --surface: rgba(12, 10, 24, .86);
        --line: rgba(255, 255, 255, .14);
        --text: #f8fbff;
        --muted: #b4aee8;
        --cyan: #00f5ff;
        --mint: #00f5c8;
        --green: #39ff14;
        --pink: #ff00e6;
        --purple: #8f00ff;
        --amber: #fff200;
        --glow: #00f5c8;
    }

    body {
        min-height: 100vh;
        background:
            radial-gradient(circle at 12% 12%, rgba(0, 245, 255, .18), transparent 27%),
            radial-gradient(circle at 86% 9%, rgba(255, 0, 230, .16), transparent 28%),
            linear-gradient(145deg, #030208 0%, #10071f 48%, #020106 100%);
        color: var(--text);
        font-family: Rajdhani, Inter, Arial, sans-serif;
        overflow-x: hidden;
    }

    button, input, textarea { font: inherit; }
    button { cursor: pointer; }

    .cursor-glow { position: fixed; width: 1px; height: 1px; pointer-events: none; }

    .navbar {
        position: sticky;
        top: 0;
        z-index: 20;
        border-bottom: 1px solid var(--line);
        background: rgba(6, 7, 10, .78);
        backdrop-filter: blur(18px);
    }

    .nav-container {
        min-height: 84px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 16px clamp(18px, 4vw, 52px);
    }

    .nav-logo, .footer-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text);
        text-decoration: none;
        white-space: nowrap;
    }

    .logo-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(17, 232, 255, .45);
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(0, 245, 255, .2), rgba(255, 0, 230, .18));
        box-shadow: 0 0 18px rgba(0, 245, 255, .34), 0 0 36px rgba(255, 0, 230, .14);
        color: var(--cyan);
        font-weight: 900;
        animation: logoGlow 3s ease-in-out infinite alternate;
    }

    @keyframes logoGlow {
        0% { box-shadow: 0 0 18px rgba(0, 245, 255, .34), 0 0 36px rgba(255, 0, 230, .14); }
        100% { box-shadow: 0 0 28px rgba(0, 245, 255, .54), 0 0 56px rgba(255, 0, 230, .24); }
    }

    .logo-text-wrap { display: grid; gap: 3px; }
    .logo-main { font-size: 20px; font-weight: 900; line-height: 1; }
    .logo-sub { color: var(--muted); font-size: 12px; font-weight: 700; }

    .nav-links {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1;
        gap: 8px;
        list-style: none;
    }

    .nav-links a {
        display: inline-flex;
        align-items: center;
        min-height: 40px;
        padding: 0 14px;
        border-radius: 999px;
        color: #dce5f4;
        text-decoration: none;
        font-size: 14px;
        font-weight: 800;
        white-space: nowrap;
    }

    .nav-links a:hover, .nav-links a.active {
        background: rgba(255, 255, 255, .08);
        color: #fff;
        box-shadow: 0 0 18px rgba(0,245,255,.14);
    }

    .nav-actions { display: flex; align-items: center; gap: 10px; }

    .btn-primary, .nav-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 0 18px;
        border: 0;
        border-radius: 8px;
        background: linear-gradient(135deg, var(--green), var(--cyan), var(--pink));
        color: #030208;
        font-size: 14px;
        font-weight: 900;
        text-decoration: none;
        box-shadow: 0 0 22px rgba(0, 245, 255, .2), 0 16px 34px rgba(255, 0, 230, .15);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-primary::before, .nav-cta::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-primary:hover, .nav-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 32px rgba(0, 245, 255, .4), 0 20px 44px rgba(255, 0, 230, .25);
    }

    .btn-primary:hover::before, .nav-cta:hover::before {
        left: 100%;
    }

    .btn-outline {
        min-height: 44px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: rgba(255,255,255,.04);
        color: #fff;
        font-weight: 900;
    }

    .btn-full { width: 100%; min-height: 54px; }

    .nav-cart, .hamburger {
        position: relative;
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: rgba(255,255,255,.04);
        color: #fff;
    }

    .nav-cart > span:first-child { font-size: 11px; font-weight: 900; }

    .cart-count {
        position: absolute;
        top: -7px;
        right: -7px;
        min-width: 21px;
        height: 21px;
        display: grid;
        place-items: center;
        border-radius: 999px;
        background: var(--green);
        color: #00160d;
        font-size: 11px;
        font-weight: 900;
    }

    .hamburger { display: none; gap: 4px; }
    .hamburger span { width: 18px; height: 2px; border-radius: 999px; background: currentColor; }

    .studio-page {
        padding: clamp(34px, 5vw, 62px) 0 clamp(54px, 7vw, 88px);
    }

    .studio-container {
        width: min(1240px, calc(100% - 32px));
        margin: 0 auto;
    }

    .studio-header {
        max-width: 760px;
        margin: 0 auto 34px;
        text-align: center;
    }

    .section-eyebrow {
        display: inline-flex;
        align-items: center;
        margin-bottom: 14px;
        padding: 8px 11px;
        border: 1px solid rgba(57, 255, 20, .34);
        border-radius: 999px;
        background: rgba(57, 255, 20, .1);
        color: var(--green);
        font-size: 12px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .studio-title {
        font-size: clamp(38px, 6vw, 72px);
        line-height: .95;
        font-weight: 900;
    }

    .glow-word {
        color: var(--mint);
        text-shadow: 0 0 14px var(--mint), 0 0 54px rgba(0,245,200,.58);
    }

    .studio-sub {
        margin-top: 12px;
        color: var(--muted);
        font-size: 18px;
        line-height: 1.55;
        font-weight: 700;
    }

    .studio-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.08fr) minmax(380px, .92fr);
        gap: clamp(22px, 4vw, 42px);
        align-items: start;
    }

    .studio-preview-wrap {
        position: sticky;
        top: 104px;
    }

    .preview-panel, .ctrl-card, .ctrl-price-card, .price-breakdown {
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        box-shadow: 0 26px 70px rgba(0, 0, 0, .42), 0 0 38px rgba(0,245,255,.08);
        backdrop-filter: blur(18px);
    }

    .preview-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid var(--line);
    }

    .live-dot-wrap {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--muted);
        font-size: 13px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .live-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background: var(--green);
        box-shadow: 0 0 16px var(--green);
        animation: livePulse 2s ease-in-out infinite;
    }

    @keyframes livePulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.2); }
    }

    .size-switcher, .anim-grid, .bg-grid {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .sz-btn, .font-btn, .anim-btn, .bg-btn {
        min-height: 38px;
        padding: 0 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: rgba(255,255,255,.045);
        color: #fff;
        font-weight: 900;
    }

    .sz-btn.active, .font-btn.active, .anim-btn.active, .bg-btn.active {
        border-color: transparent;
        background: linear-gradient(135deg, var(--cyan), var(--pink), var(--purple));
        color: #fff;
        box-shadow: 0 0 18px rgba(0,245,255,.28), 0 12px 30px rgba(255,0,230,.18);
    }

    .preview-canvas {
        position: relative;
        min-height: 520px;
        display: grid;
        place-items: center;
        padding: 40px;
        background: #0a0a14;
        overflow: hidden;
    }

    .preview-grid-bg {
        position: absolute;
        inset: 0;
        background:
            repeating-linear-gradient(90deg, rgba(0,245,255,.08) 0 1px, transparent 1px 58px),
            repeating-linear-gradient(0deg, rgba(255,0,230,.055) 0 1px, transparent 1px 58px);
    }

    .preview-frame {
        position: relative;
        z-index: 1;
        width: min(84%, 520px);
        min-height: 220px;
        display: grid;
        place-items: center;
        border: 1px solid rgba(0,245,200,.35);
        border-radius: 8px;
        background: radial-gradient(circle at center, rgba(0,245,200,.12), rgba(255,255,255,.025));
        box-shadow: inset 0 1px 0 rgba(255,255,255,.12), 0 0 24px rgba(0,245,200,.2);
    }

    .preview-glow-ring {
        position: absolute;
        inset: 14px;
        border: 1px solid var(--mint);
        border-radius: 8px;
        opacity: .42;
    }

    .preview-sign-text {
        position: relative;
        z-index: 1;
        max-width: 88%;
        font-size: clamp(2rem, 5vw, 3.9rem);
        line-height: 1;
        text-align: center;
        word-break: break-word;
        text-shadow: 0 0 8px currentColor, 0 0 20px currentColor, 0 0 50px currentColor;
    }

    .preview-info-bar {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        padding: 14px;
        border-top: 1px solid var(--line);
    }

    .pib-item {
        padding: 10px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: rgba(0,0,0,.24);
    }

    .pib-label {
        display: block;
        color: var(--muted);
        font-size: 11px;
        font-weight: 900;
        text-transform: uppercase;
    }

    .pib-val {
        display: block;
        margin-top: 4px;
        color: #fff;
        font-size: 13px;
        font-weight: 900;
    }

    .studio-controls {
        display: grid;
        gap: 16px;
    }

    .ctrl-price-card, .ctrl-card, .price-breakdown {
        padding: 18px;
    }

    .stars-row {
        color: var(--amber);
        font-size: 15px;
        font-weight: 900;
    }

    .review-ct {
        color: #dce5f4;
        margin-left: 8px;
    }

    .total-price-display {
        margin-top: 10px;
        color: var(--cyan);
        font-size: 34px;
        font-weight: 900;
        text-shadow: 0 0 16px rgba(0,245,255,.45);
    }

    .price-note {
        display: block;
        margin-top: 2px;
        color: var(--muted);
        font-size: 13px;
        font-weight: 800;
        text-shadow: none;
    }

    .ctrl-label {
        display: block;
        margin-bottom: 10px;
        color: #fff;
        font-size: 15px;
        font-weight: 900;
    }

    .sign-textarea {
        width: 100%;
        min-height: 92px;
        resize: vertical;
        padding: 14px;
        border: 1px solid var(--line);
        border-radius: 8px;
        outline: 0;
        background: rgba(0,0,0,.28);
        color: #fff;
        font-family: 'Dancing Script', cursive;
        font-size: 28px;
    }

    .sign-textarea:focus, .newsletter-input:focus {
        border-color: rgba(17,232,255,.72);
        box-shadow: 0 0 0 4px rgba(17,232,255,.1);
    }

    .char-count {
        margin-top: 8px;
        color: var(--muted);
        text-align: right;
        font-size: 12px;
        font-weight: 800;
    }

    .font-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .color-swatches {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .color-swatch {
        width: 42px;
        height: 42px;
        border: 1px solid rgba(255,255,255,.45);
        border-radius: 999px;
        transition: transform .18s ease;
    }

    .color-swatch:hover { transform: translateY(-3px) scale(1.05); }
    .color-swatch.active { outline: 3px solid #fff; outline-offset: 3px; }

    .custom-color-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }

    .ctrl-sublabel, .slider-labels {
        color: var(--muted);
        font-size: 12px;
        font-weight: 800;
    }

    #customColor {
        width: 46px;
        height: 36px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: transparent;
    }

    .bg-grid, .anim-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .glow-slider {
        width: 100%;
        accent-color: var(--mint);
    }

    .slider-labels {
        display: flex;
        justify-content: space-between;
        margin-top: 8px;
    }

    .price-breakdown {
        display: grid;
        gap: 10px;
    }

    .pb-row, .pb-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        color: var(--muted);
        font-weight: 800;
    }

    .pb-total {
        margin-top: 8px;
        padding-top: 12px;
        border-top: 1px solid var(--line);
        color: #fff;
        font-size: 19px;
        font-weight: 900;
    }

    .pb-total-val {
        color: var(--cyan);
    }

    .studio-cta {
        display: grid;
        gap: 10px;
    }

    .guarantee-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
    }

    .guarantee-chips span {
        padding: 7px 9px;
        border: 1px solid var(--line);
        border-radius: 999px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 800;
    }

    .footer {
        position: relative;
        margin-top: 20px;
        border-top: 1px solid var(--line);
        background:
            radial-gradient(circle at 14% 0%, rgba(0,245,255,.16), transparent 34%),
            radial-gradient(circle at 88% 18%, rgba(255,0,230,.12), transparent 30%),
            rgba(3,2,8,.92);
        overflow: hidden;
    }

    .footer-glow { position: absolute; inset: 0; pointer-events: none; background: linear-gradient(90deg, transparent, rgba(0,245,255,.1), transparent); }
    .footer-container { position: relative; z-index: 1; max-width: 1220px; margin: 0 auto; padding: 42px clamp(16px, 4vw, 34px) 24px; }
    .footer-top { display: grid; grid-template-columns: minmax(240px, 1.35fr) repeat(3, minmax(150px, .75fr)); gap: clamp(24px, 4vw, 44px); }
    .footer-logo span { font-size: 24px; font-weight: 900; }
    .footer-tagline { max-width: 360px; margin-top: 14px; color: var(--muted); line-height: 1.6; font-size: 14px; font-weight: 700; }
    .footer-socials { display: flex; gap: 10px; margin-top: 18px; }
    .social-btn { width: 40px; height: 40px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.045); text-decoration: none; }
    .footer-col-title { margin-bottom: 14px; color: #fff; font-size: 15px; font-weight: 900; }
    .footer-col ul { display: grid; gap: 10px; list-style: none; }
    .footer-col a, .footer-contact-list li { color: var(--muted); font-size: 14px; font-weight: 700; text-decoration: none; }
    .footer-col a:hover { color: #fff; }
    .footer-bottom { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-top: 34px; padding-top: 20px; border-top: 1px solid var(--line); color: var(--muted); font-size: 13px; font-weight: 700; }
    .footer-bottom-links { display: flex; gap: 16px; flex-wrap: wrap; }
    .footer-bottom-links a { color: var(--muted); text-decoration: none; }

    @keyframes neonFlicker {
        0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% { opacity: 1; }
        20%, 24%, 55% { opacity: .72; }
    }

    @keyframes neonPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.04); }
    }

    @keyframes neonBreathe {
        0%, 100% { opacity: .84; filter: brightness(.92); }
        50% { opacity: 1; filter: brightness(1.18); }
    }

    @media (max-width: 1050px) {
        .nav-container { flex-wrap: wrap; }
        .nav-links { order: 3; width: 100%; justify-content: flex-start; overflow-x: auto; padding-bottom: 2px; }
        .studio-layout { grid-template-columns: 1fr; }
        .studio-preview-wrap { position: relative; top: auto; }
        .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .nav-container { position: relative; gap: 14px; }
        .logo-main { font-size: 17px; }
        .logo-sub, .nav-cta { display: none; }
        .nav-actions { margin-left: auto; }
        .hamburger { display: grid; }
        .nav-links {
            position: absolute;
            left: 0;
            right: 0;
            top: 100%;
            display: none;
            flex-direction: column;
            align-items: stretch;
            width: 100%;
            padding: 12px 18px 16px;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            background: rgba(6,7,10,.96);
        }
        .navbar.nav-open .nav-links { display: flex; }
        .nav-links a { border-radius: 8px; }
        .studio-title { font-size: 42px; }
        .preview-topbar, .preview-info-bar, .font-grid, .bg-grid, .anim-grid, .footer-top { grid-template-columns: 1fr; }
        .preview-topbar, .footer-bottom { align-items: flex-start; flex-direction: column; }
        .preview-canvas { min-height: 390px; padding: 22px; }
        .preview-frame { width: 100%; }
        .preview-info-bar { display: grid; }
    }
</style>
@endpush

@section('content')

<section class="studio-page">
    <div class="studio-container">

        {{-- PAGE HEADER --}}
        <div class="studio-header">
            <div class="section-eyebrow">Live Design Studio</div>
            <h1 class="studio-title">Design Your <span class="glow-word">Custom</span> Sign</h1>
            <p class="studio-sub">Type, customize & preview your neon sign in real time. No design skills needed.</p>
        </div>

        <div class="studio-layout">

            {{-- LEFT: LIVE PREVIEW --}}
            <div class="studio-preview-wrap">
                <div class="preview-panel">
                    <div class="preview-topbar">
                        <div class="live-dot-wrap"><span class="live-dot"></span> Live Preview</div>
                        <div class="size-switcher">
                            <button class="sz-btn active" data-size="small">Small</button>
                            <button class="sz-btn" data-size="medium">Medium</button>
                            <button class="sz-btn" data-size="large">Large</button>
                        </div>
                    </div>

                    <div class="preview-canvas" id="previewCanvas">
                        <div class="preview-grid-bg"></div>
                        <div class="preview-frame" id="previewFrame">
                            <div class="preview-glow-ring" id="previewGlowRing"></div>
                            <div class="preview-sign-text" id="previewText"
                                 style="font-family:'Dancing Script',cursive;color:#00f5c8">
                                Your Sign Here
                            </div>
                        </div>
                    </div>

                    <div class="preview-info-bar">
                        <div class="pib-item">
                            <span class="pib-label">Build</span>
                            <span class="pib-val">🔮 Acrylic</span>
                        </div>
                        <div class="pib-item">
                            <span class="pib-label">Power</span>
                            <span class="pib-val">⚡ LED Safe</span>
                        </div>
                        <div class="pib-item">
                            <span class="pib-label">Ship</span>
                            <span class="pib-val">📦 Free</span>
                        </div>
                        <div class="pib-item">
                            <span class="pib-label">Warranty</span>
                            <span class="pib-val">✅ 2 Years</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: CONTROLS --}}
            <div class="studio-controls">

                <div class="ctrl-price-card">
                    <div class="stars-row">★★★★★ <span class="review-ct">363 reviews</span></div>
                    <div class="total-price-display">
                        ₹<span id="totalPrice">2499</span>
                        <span class="price-note">+ Free Shipping</span>
                    </div>
                </div>

                <div class="ctrl-card">
                    <label class="ctrl-label">Sign Text</label>
                    <textarea class="sign-textarea" id="signInput"
                              placeholder="Type your sign text here..."
                              maxlength="60">Your Sign Here</textarea>
                    <div class="char-count"><span id="charCount">14</span>/60</div>
                </div>

                <div class="ctrl-card">
                    <label class="ctrl-label">Font Style</label>
                    <div class="font-grid">
                        @foreach([
                            ['Dancing Script','Script','cursive'],
                            ['Pacifico','Retro','cursive'],
                            ['Orbitron','Cyber','monospace'],
                            ['Satisfy','Casual','cursive'],
                            ['Righteous','Bold','cursive'],
                            ['Bebas Neue','Display','cursive'],
                        ] as [$font, $label, $type])
                        <button class="font-btn {{ $font === 'Dancing Script' ? 'active' : '' }}"
                                data-font="{{ $font }}"
                                style="font-family:'{{ $font }}',{{ $type }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <div class="ctrl-card">
                    <label class="ctrl-label">Glow Color</label>
                    <div class="color-swatches">
                        @foreach([
                            ['#00f5c8','Cyan','rgba(0,245,200,0.15)'],
                            ['#ff4bc8','Pink','rgba(255,75,200,0.15)'],
                            ['#7b61ff','Purple','rgba(123,97,255,0.15)'],
                            ['#ff6b35','Orange','rgba(255,107,53,0.15)'],
                            ['#ffd700','Gold','rgba(255,215,0,0.15)'],
                            ['#00d4ff','Blue','rgba(0,212,255,0.15)'],
                            ['#39ff14','Green','rgba(57,255,20,0.15)'],
                            ['#ff1744','Red','rgba(255,23,68,0.15)'],
                        ] as [$hex, $name, $bg])
                        <button class="color-swatch {{ $hex === '#00f5c8' ? 'active' : '' }}"
                                data-color="{{ $hex }}"
                                data-bg="{{ $bg }}"
                                style="background: radial-gradient(circle at 40% 35%, {{ $hex }}99, {{ $hex }})"
                                title="{{ $name }}"></button>
                        @endforeach
                    </div>
                    <div class="custom-color-row">
                        <label class="ctrl-sublabel">Custom color:</label>
                        <input type="color" id="customColor" value="#00f5c8">
                        <span class="ctrl-sublabel">Pick any hex color</span>
                    </div>
                </div>

                <div class="ctrl-card">
                    <label class="ctrl-label">Board Background</label>
                    <div class="bg-grid">
                        @foreach([
                            ['dark','#0a0a14','Dark'],
                            ['charcoal','#1a1a2e','Charcoal'],
                            ['black','#000','Pure Black'],
                            ['navy','#0d1b2a','Navy'],
                        ] as [$key, $hex, $label])
                        <button class="bg-btn {{ $key === 'dark' ? 'active' : '' }}"
                                data-bg="{{ $hex }}"
                                style="background:{{ $hex }};border-color:#444">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <div class="ctrl-card">
                    <label class="ctrl-label">Glow Intensity</label>
                    <input type="range" class="glow-slider" id="glowIntensity" min="20" max="100" value="80">
                    <div class="slider-labels"><span>Subtle</span><span>⚡ Max Glow</span></div>
                </div>

                <div class="ctrl-card">
                    <label class="ctrl-label">Animation Mode</label>
                    <div class="anim-grid">
                        @foreach([
                            ['flicker','⚡ Flicker'],
                            ['pulse','💓 Pulse'],
                            ['breathe','🌊 Breathe'],
                            ['solid','◼ Solid'],
                        ] as [$key, $label])
                        <button class="anim-btn {{ $key === 'flicker' ? 'active' : '' }}"
                                data-anim="{{ $key }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="price-breakdown">
                    <div class="pb-row"><span>Base sign</span><span id="pbBase">₹2,499</span></div>
                    <div class="pb-row"><span>Size upgrade</span><span id="pbSize">₹0</span></div>
                    <div class="pb-row"><span>Custom color</span><span id="pbColor">₹0</span></div>
                    <div class="pb-total">
                        <span>Total</span>
                        <span class="pb-total-val">₹<span id="pbTotal">2,499</span></span>
                    </div>
                </div>

                <div class="studio-cta">
                    <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
                        @csrf
                        <input type="hidden" name="sign_text" id="formSignText">
                        <input type="hidden" name="font" id="formFont">
                        <input type="hidden" name="color" id="formColor">
                        <input type="hidden" name="size" id="formSize">
                        <input type="hidden" name="price" id="formPrice">
                        <button type="submit" class="btn-primary btn-full">🛒 Add to Cart</button>
                    </form>
                    <div class="guarantee-chips">
                        <span>✓ Free Returns</span>
                        <span>✓ 2-Year Warranty</span>
                        <span>✓ Handmade</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
let state = {
    text: 'Your Sign Here',
    font: 'Dancing Script',
    color: '#00f5c8',
    size: 'small',
    anim: 'flicker',
    intensity: 80,
    customColor: false,
    sizeUpgrade: 0
};

const previewText = document.getElementById('previewText');
const previewGlowRing = document.getElementById('previewGlowRing');
const previewCanvas = document.getElementById('previewCanvas');

function applyGlow() {
    const c = state.color;
    const mult = state.intensity / 100;
    previewText.style.color = c;
    previewText.style.textShadow = `0 0 ${8*mult}px ${c}, 0 0 ${20*mult}px ${c}, 0 0 ${50*mult}px ${c}, 0 0 ${100*mult}px ${c}`;
    previewGlowRing.style.borderColor = c;
    previewGlowRing.style.boxShadow = `0 0 20px ${c}33`;
}

document.getElementById('signInput').addEventListener('input', function() {
    state.text = this.value || 'Your Sign Here';
    previewText.textContent = state.text;
    document.getElementById('charCount').textContent = this.value.length;
    document.getElementById('formSignText').value = state.text;
});

document.querySelectorAll('.font-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.font-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        state.font = btn.dataset.font;
        previewText.style.fontFamily = `'${state.font}', cursive`;
        document.getElementById('formFont').value = state.font;
    });
});

document.querySelectorAll('.color-swatch').forEach(sw => {
    sw.addEventListener('click', () => {
        document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
        sw.classList.add('active');
        state.color = sw.dataset.color;
        state.customColor = false;
        applyGlow();
        updatePrice();
        document.getElementById('customColor').value = state.color;
        document.getElementById('formColor').value = state.color;
    });
});

document.getElementById('customColor').addEventListener('input', function() {
    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
    state.color = this.value;
    state.customColor = true;
    applyGlow();
    updatePrice();
    document.getElementById('formColor').value = state.color;
});

const sizePrices = { small: 0, medium: 800, large: 1800 };
const sizeFontSizes = { small: 'clamp(1.6rem,4vw,2.4rem)', medium: 'clamp(2rem,5vw,3rem)', large: 'clamp(2.6rem,6vw,4rem)' };
document.querySelectorAll('.sz-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.sz-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        state.size = btn.dataset.size;
        state.sizeUpgrade = sizePrices[state.size];
        previewText.style.fontSize = sizeFontSizes[state.size];
        updatePrice();
        document.getElementById('formSize').value = state.size;
    });
});

document.getElementById('glowIntensity').addEventListener('input', function() {
    state.intensity = parseInt(this.value);
    applyGlow();
});

const animMap = {
    flicker: 'neonFlicker 4s ease-in-out infinite',
    pulse: 'neonPulse 1.5s ease-in-out infinite',
    breathe: 'neonBreathe 3s ease-in-out infinite',
    solid: 'none'
};
document.querySelectorAll('.anim-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.anim-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        state.anim = btn.dataset.anim;
        previewText.style.animation = animMap[state.anim];
    });
});

document.querySelectorAll('.bg-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.bg-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        previewCanvas.style.background = btn.dataset.bg;
    });
});

function updatePrice() {
    const base = 2499;
    const colorAdd = state.customColor ? 299 : 0;
    const total = base + state.sizeUpgrade + colorAdd;
    document.getElementById('totalPrice').textContent = total.toLocaleString('en-IN');
    document.getElementById('pbSize').textContent = state.sizeUpgrade ? `+₹${state.sizeUpgrade.toLocaleString('en-IN')}` : '₹0';
    document.getElementById('pbColor').textContent = colorAdd ? `₹${colorAdd}` : '₹0';
    document.getElementById('pbTotal').textContent = total.toLocaleString('en-IN');
    document.getElementById('formPrice').value = total;
}

const params = new URLSearchParams(window.location.search);
if (params.get('text')) {
    document.getElementById('signInput').value = params.get('text');
    previewText.textContent = params.get('text');
    state.text = params.get('text');
    document.getElementById('charCount').textContent = state.text.length;
}
if (params.get('color')) {
    state.color = params.get('color');
    document.getElementById('customColor').value = params.get('color');
}

document.getElementById('formSignText').value = state.text;
document.getElementById('formFont').value = state.font;
document.getElementById('formColor').value = state.color;
document.getElementById('formSize').value = state.size;
previewText.style.animation = animMap[state.anim];
applyGlow();
updatePrice();
</script>
@endpush
