@extends('layouts.app')
@section('title', 'Contact - GlowCraft')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
        --line: rgba(255,255,255,.14);
        --text: #f8fbff;
        --muted: #b4aee8;
        --cyan: #00f5ff;
        --green: #39ff14;
        --pink: #ff00e6;
        --surface: rgba(12,10,24,.86);
    }
    body {
        min-height: 100vh;
        background: radial-gradient(circle at 12% 12%, rgba(0,245,255,.18), transparent 27%), radial-gradient(circle at 86% 9%, rgba(255,0,230,.16), transparent 28%), linear-gradient(145deg, #030208 0%, #10071f 48%, #020106 100%);
        color: var(--text);
        font-family: Rajdhani, Arial, sans-serif;
        overflow-x: hidden;
    }
    button, input, select, textarea { font: inherit; }
    button { cursor: pointer; }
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
    .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,.08); color: #fff; box-shadow: 0 0 18px rgba(0,245,255,.14); }
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-cta, .btn-primary { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 18px; border: 0; border-radius: 8px; background: linear-gradient(135deg, var(--green), var(--cyan), var(--pink)); color: #030208; font-size: 14px; font-weight: 900; text-decoration: none; }
    .nav-cart, .hamburger { position: relative; width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid var(--line); border-radius: 12px; background: rgba(255,255,255,.04); color: #fff; }
    .nav-cart > span:first-child { font-size: 11px; font-weight: 900; }
    .cart-count { position: absolute; top: -7px; right: -7px; min-width: 21px; height: 21px; display: grid; place-items: center; border-radius: 999px; background: var(--green); color: #00160d; font-size: 11px; font-weight: 900; }
    .hamburger { display: none; gap: 4px; }
    .hamburger span { width: 18px; height: 2px; border-radius: 999px; background: currentColor; }

    .contact-page { padding: clamp(42px, 6vw, 78px) 0; }
    .section-container { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
    .page-hero-header { max-width: 780px; margin: 0 auto 34px; text-align: center; }
    .section-eyebrow { display: inline-flex; margin-bottom: 14px; padding: 8px 11px; border: 1px solid rgba(57,255,20,.34); border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 12px; font-weight: 900; text-transform: uppercase; }
    .page-hero-title { font-size: clamp(38px, 6vw, 70px); line-height: .98; font-weight: 900; }
    .glow-word { color: var(--cyan); text-shadow: 0 0 14px var(--cyan), 0 0 54px rgba(0,245,255,.58); }
    .page-hero-sub { margin-top: 12px; color: var(--muted); font-size: 18px; line-height: 1.55; font-weight: 700; }

    .contact-layout { display: grid; grid-template-columns: minmax(280px, .8fr) minmax(0, 1.2fr); gap: clamp(22px, 4vw, 42px); align-items: start; }
    .contact-info-card, .contact-form, .why-us-band {
        border: 1px solid var(--line);
        border-radius: 8px;
        background: var(--surface);
        box-shadow: 0 26px 70px rgba(0,0,0,.42), 0 0 38px rgba(0,245,255,.08);
        backdrop-filter: blur(18px);
    }
    .contact-info-card { position: relative; overflow: hidden; padding: 24px; }
    .ci-glow-orb { position: absolute; width: 180px; height: 180px; right: -70px; top: -70px; border-radius: 999px; background: radial-gradient(circle, rgba(0,245,255,.18), transparent 68%); pointer-events: none; }
    .ci-title { position: relative; font-size: 30px; font-weight: 900; }
    .ci-sub { position: relative; margin-top: 8px; color: var(--muted); line-height: 1.55; font-weight: 700; }
    .ci-items { display: grid; gap: 12px; margin-top: 22px; }
    .ci-item { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid var(--line); border-radius: 8px; background: rgba(0,0,0,.24); }
    .ci-icon { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 8px; background: rgba(255,255,255,.045); }
    .ci-label { color: var(--muted); font-size: 12px; font-weight: 900; text-transform: uppercase; }
    .ci-val { margin-top: 2px; color: #fff; font-weight: 900; }

    .contact-form { display: grid; gap: 16px; padding: 22px; }
    .form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .form-label { display: block; margin-bottom: 8px; color: #fff; font-size: 14px; font-weight: 900; }
    .form-input, .form-select, .form-textarea {
        width: 100%;
        border: 1px solid var(--line);
        border-radius: 8px;
        outline: 0;
        background: rgba(0,0,0,.28);
        color: #fff;
        font-weight: 800;
    }
    .form-input, .form-select { min-height: 48px; padding: 0 14px; }
    .form-select option { background: #100b22; color: #fff; }
    .form-textarea { min-height: 118px; resize: vertical; padding: 14px; }
    .form-input:focus, .form-select:focus, .form-textarea:focus { border-color: rgba(17,232,255,.72); box-shadow: 0 0 0 4px rgba(17,232,255,.1); }
    .form-input.error { border-color: #ff1744; }
    .form-error { display: block; margin-top: 6px; color: #ff6b8a; font-size: 12px; font-weight: 800; }
    .budget-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .budget-option { display: flex; align-items: center; gap: 8px; min-height: 42px; padding: 0 12px; border: 1px solid var(--line); border-radius: 8px; background: rgba(255,255,255,.045); color: #dce5f4; font-weight: 800; }
    .btn-full { width: 100%; min-height: 54px; }
    .alert-success { margin-bottom: 14px; padding: 14px 16px; border: 1px solid rgba(57,255,20,.4); border-radius: 8px; background: rgba(57,255,20,.1); color: var(--green); font-weight: 900; }
    .why-us-band { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-top: 30px; padding: 18px; }
    .wub-item { color: #fff; text-align: center; font-weight: 900; }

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

    @media (max-width: 900px) {
        .contact-layout { grid-template-columns: 1fr; }
        .why-us-band, .footer-top { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .nav-container { flex-wrap: wrap; }
        .logo-sub, .nav-cta { display: none; }
        .form-row, .budget-grid, .why-us-band, .footer-top { grid-template-columns: 1fr; }
        .footer-bottom { align-items: flex-start; flex-direction: column; }
    }
</style>
@endpush

@section('content')
<section class="contact-page">
    <div class="section-container">

        <div class="page-hero-header">
            <div class="section-eyebrow">Get In Touch</div>
            <h1 class="page-hero-title">Let's Build Something <span class="glow-word">Glowing</span></h1>
            <p class="page-hero-sub">Tell us about your project. We'll reply within 24 hours with ideas & a free quote.</p>
        </div>

        <div class="contact-layout">
            <div class="contact-info">
                <div class="contact-info-card">
                    <div class="ci-header">
                        <div class="ci-glow-orb"></div>
                        <h2 class="ci-title">Talk to Us</h2>
                        <p class="ci-sub">Available Mon-Sat, 9am-7pm IST. WhatsApp available 24/7.</p>
                    </div>
                    <div class="ci-items">
                        @foreach([
                            ['📞','Phone','+91 98765 43210'],
                            ['✉️','Email','hello@glowcraft.in'],
                            ['📍','Location','Tamil Nadu, India'],
                            ['💬','WhatsApp','Chat with us anytime'],
                            ['⏱️','Response','Within 24 hours'],
                        ] as [$icon, $label, $val])
                        <div class="ci-item">
                            <div class="ci-icon">{{ $icon }}</div>
                            <div>
                                <div class="ci-label">{{ $label }}</div>
                                <div class="ci-val">{{ $val }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="contact-form-wrap">
                @if(session('success'))
                    <div class="alert-success">✅ {{ session('success') }}</div>
                @endif

                <form class="contact-form" action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" class="form-input @error('name') error @enderror"
                                   placeholder="Enter your name" value="{{ old('name') }}" required>
                            @error('name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone / WhatsApp *</label>
                            <input type="tel" name="phone" class="form-input @error('phone') error @enderror"
                                   placeholder="+91 XXXXX XXXXX" value="{{ old('phone') }}" required>
                            @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-input"
                               placeholder="your@email.com" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Service Needed *</label>
                        <select name="service" class="form-select" required>
                            <option value="" disabled selected>Choose a service...</option>
                            @foreach(['Business Sign','Wedding Sign','Home Decor Sign','Event Sign','Restaurant Sign','Custom Design','Bulk Order'] as $svc)
                            <option value="{{ $svc }}" {{ old('service') === $svc ? 'selected' : '' }}>{{ $svc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Budget Range</label>
                        <div class="budget-grid">
                            @foreach(['Under ₹2,000','₹2,000 - ₹5,000','₹5,000 - ₹10,000','₹10,000+'] as $budget)
                            <label class="budget-option">
                                <input type="radio" name="budget" value="{{ $budget }}" {{ old('budget') === $budget ? 'checked' : '' }}> {{ $budget }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tell Us About Your Project</label>
                        <textarea name="message" class="form-textarea" rows="4"
                                  placeholder="Describe your sign - text, colors, size, where it will be used...">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn-primary btn-full">Send Message →</button>
                </form>
            </div>
        </div>

        <div class="why-us-band reveal">
            @foreach(['5000+ Signs Made','2 Year Warranty','Free Shipping India','24/7 WhatsApp Support'] as $item)
            <div class="wub-item">✦ {{ $item }}</div>
            @endforeach
        </div>

    </div>
</section>
@endsection
