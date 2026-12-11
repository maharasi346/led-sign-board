@extends('layouts.app')

@section('title', 'My Designs - GlowCraft')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Dancing+Script:wght@700&family=Pacifico&family=Orbitron:wght@400;700;900&display=swap');

    * { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --line: rgba(255,255,255,.14); --text: #f8fbff; --muted: #b4aee8; --cyan: #00f5ff; --green: #39ff14; --pink: #ff00e6; --surface: rgba(12,10,24,.86); }
    body { min-height: 100vh; background: radial-gradient(circle at 12% 12%, rgba(0,245,255,.18), transparent 27%), radial-gradient(circle at 86% 9%, rgba(255,0,230,.16), transparent 28%), linear-gradient(145deg, #030208 0%, #10071f 48%, #020106 100%); color: var(--text); font-family: Rajdhani, Arial, sans-serif; overflow-x: hidden; }
    button { cursor: pointer; font: inherit; }

    .navbar { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid var(--line); background: rgba(6,7,10,.78); backdrop-filter: blur(18px); }
    .nav-container { min-height: 84px; display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 16px clamp(18px, 4vw, 52px); }
    .nav-logo { display: flex; align-items: center; gap: 12px; color: var(--text); text-decoration: none; white-space: nowrap; }
    .logo-icon { width: 44px; height: 44px; display: grid; place-items: center; border: 1px solid rgba(17,232,255,.45); border-radius: 12px; background: linear-gradient(135deg, rgba(0,245,255,.2), rgba(255,0,230,.18)); color: var(--cyan); font-weight: 900; }
    .logo-text-wrap { display: grid; gap: 3px; }
    .logo-main { font-size: 20px; font-weight: 900; line-height: 1; }
    .logo-sub { color: var(--muted); font-size: 12px; font-weight: 700; }
    .nav-links { display: flex; align-items: center; justify-content: center; flex: 1; gap: 8px; list-style: none; }
    .nav-links a { display: inline-flex; align-items: center; min-height: 40px; padding: 0 14px; border-radius: 999px; color: #dce5f4; text-decoration: none; font-size: 14px; font-weight: 800; }
    .nav-links a:hover, .nav-links a.active { background: rgba(255,255,255,.08); color: #fff; }
    .nav-actions { display: flex; align-items: center; gap: 10px; }
    .nav-cta, .btn-primary { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 18px; border: 0; border-radius: 8px; background: linear-gradient(135deg, var(--green), var(--cyan), var(--pink)); color: #030208; font-size: 14px; font-weight: 900; text-decoration: none; }

    .designs-page { padding: clamp(42px, 6vw, 78px) 0; }
    .designs-container { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
    .designs-header { max-width: 740px; margin-bottom: 28px; }
    .section-eyebrow { display: inline-flex; margin-bottom: 14px; padding: 8px 11px; border: 1px solid rgba(57,255,20,.34); border-radius: 999px; background: rgba(57,255,20,.1); color: var(--green); font-size: 12px; font-weight: 900; text-transform: uppercase; }
    .designs-title { font-size: clamp(38px, 6vw, 70px); line-height: .98; font-weight: 900; }
    .designs-sub { margin-top: 12px; color: var(--muted); font-size: 18px; line-height: 1.55; font-weight: 700; }
    .alert-success { margin-bottom: 16px; padding: 14px 16px; border: 1px solid rgba(57,255,20,.4); border-radius: 8px; background: rgba(57,255,20,.1); color: var(--green); font-weight: 900; }

    .designs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    .design-card { border: 1px solid var(--line); border-radius: 8px; background: var(--surface); overflow: hidden; box-shadow: 0 26px 70px rgba(0,0,0,.42), 0 0 38px rgba(0,245,255,.08); }
    .design-preview { min-height: 150px; display: grid; place-items: center; padding: 20px; background: radial-gradient(circle at center, rgba(0,245,255,.12), #0d0820); }
    .design-text { font-size: 24px; text-align: center; word-break: break-word; line-height: 1.2; }
    .design-info { padding: 16px; }
    .design-name { color: #fff; font-size: 18px; font-weight: 900; margin-bottom: 8px; }
    .design-meta { color: var(--muted); font-size: 13px; font-weight: 700; margin-bottom: 4px; }
    .design-price { color: var(--cyan); font-size: 20px; font-weight: 900; margin: 12px 0; }
    .design-actions { display: flex; gap: 8px; margin-top: 12px; }
    .btn-small { flex: 1; min-height: 36px; padding: 0 12px; border: 1px solid var(--line); border-radius: 6px; background: rgba(255,255,255,.045); color: #fff; font-size: 12px; font-weight: 900; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
    .btn-small:hover { background: rgba(255,255,255,.08); }
    .btn-delete { background: rgba(255,0,0,.1); border-color: rgba(255,0,0,.3); color: #ff4444; }
    .btn-delete:hover { background: rgba(255,0,0,.2); }

    .empty-designs { border: 1px solid var(--line); border-radius: 8px; background: var(--surface); padding: 50px; text-align: center; }
    .empty-designs h2 { font-size: 32px; font-weight: 900; margin-bottom: 8px; }
    .empty-designs p { color: var(--muted); font-weight: 700; margin-bottom: 20px; }

    .footer { border-top: 1px solid var(--line); background: rgba(3,2,8,.92); }
    .footer-container { max-width: 1220px; margin: 0 auto; padding: 42px clamp(16px, 4vw, 34px) 24px; }
    .footer-top { display: grid; grid-template-columns: minmax(240px, 1.35fr) repeat(3, minmax(150px, .75fr)); gap: clamp(24px, 4vw, 44px); }
    .footer-col-title { margin-bottom: 14px; color: #fff; font-size: 15px; font-weight: 900; }
    .footer-col ul { display: grid; gap: 10px; list-style: none; }
    .footer-col a { text-decoration: none; color: var(--muted); font-size: 14px; font-weight: 700; }

    @media (max-width: 640px) { .designs-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<section class="designs-page">
    <div class="designs-container">
        <div class="designs-header">
            <div class="section-eyebrow">📚 Your Collection</div>
            <h1 class="designs-title">My Saved Designs</h1>
            <p class="designs-sub">View, edit, and reuse your custom sign designs.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        @if($designs->count())
            <div class="designs-grid">
                @foreach($designs as $design)
                    <div class="design-card">
                        <div class="design-preview">
                            <div class="design-text" style="font-family:'{{ $design->font_family }}', cursive; color:{{ $design->color }}; text-shadow: 0 0 14px {{ $design->color }}, 0 0 38px {{ $design->color }}">
                                {{ Str::limit($design->sign_text, 30) }}
                            </div>
                        </div>
                        <div class="design-info">
                            <h3 class="design-name">{{ $design->name }}</h3>
                            <div class="design-meta">
                                <div>Font: {{ $design->font_family }}</div>
                                <div>Size: {{ ucfirst($design->size) }} · Intensity: {{ $design->intensity }}%</div>
                                <div>Created: {{ $design->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="design-price">₹{{ number_format($design->price) }}</div>
                            <div class="design-actions">
                                <a href="{{ route('designs.load', $design) }}" class="btn-small" style="background: rgba(0,245,255,.1); border-color: rgba(0,245,200,.3); color: var(--cyan);">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('designs.destroy', $design) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-small btn-delete" style="width: 100%;" onclick="return confirm('Delete this design?')">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-designs">
                <h2>No saved designs yet</h2>
                <p>Create and save your first custom glow sign design!</p>
                <a href="{{ route('customize') }}" class="btn-primary">🎨 Design Your Sign</a>
            </div>
        @endif

        <div style="margin-top: 40px; text-align: center;">
            <a href="{{ route('customize') }}" class="btn-primary">Create New Design</a>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-top">
            <div>
                <div style="color: var(--text); font-size: 18px; font-weight: 900;">🌟 GlowCraft</div>
                <p style="color: var(--muted); font-size: 14px; margin-top: 8px;">Custom LED neon signs for every vibe.</p>
            </div>
            <div>
                <div class="footer-col-title">Shop</div>
                <ul class="footer-col">
                    <li><a href="{{ route('products') }}">Products</a></li>
                    <li><a href="{{ route('customize') }}">Design Studio</a></li>
                    <li><a href="{{ route('designs.index') }}">My Designs</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Support</div>
                <ul class="footer-col">
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Info</div>
                <ul class="footer-col">
                    <li><a href="#">Terms</a></li>
                    <li><a href="#">Privacy</a></li>
                    <li><a href="#">Returns</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
@endsection
