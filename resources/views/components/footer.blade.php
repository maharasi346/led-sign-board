<footer class="footer">
    <div class="footer-glow"></div>
    <div class="footer-container">

        <div class="footer-top">
            {{-- Brand --}}
            <div class="footer-brand">
                <div class="footer-logo">
                    <div class="logo-icon">LED</div>
                    <span>GlowCraft</span>
                </div>
                <p class="footer-tagline">Handcrafted neon signs that light up your world. Every sign made with precision and passion.</p>
                <div class="footer-socials">
                    <a href="#" class="social-btn" aria-label="Instagram">📸</a>
                    <a href="#" class="social-btn" aria-label="Facebook">📘</a>
                    <a href="#" class="social-btn" aria-label="YouTube">▶️</a>
                    <a href="#" class="social-btn" aria-label="WhatsApp">💬</a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="footer-col">
                <h4 class="footer-col-title">Quick Links</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('products') }}">Products</a></li>
                    <li><a href="{{ route('customize') }}">Customize</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            {{-- Services --}}
            <div class="footer-col">
                <h4 class="footer-col-title">Services</h4>
                <ul>
                    <li><a href="#">Business Signs</a></li>
                    <li><a href="#">Wedding Signs</a></li>
                    <li><a href="#">Home Decor</a></li>
                    <li><a href="#">Event Signs</a></li>
                    <li><a href="#">Bulk Orders</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div class="footer-col">
                <h4 class="footer-col-title">Contact</h4>
                <ul class="footer-contact-list">
                    <li>📞 +91 98765 43210</li>
                    <li>✉️ hello@glowcraft.in</li>
                    <li>📍 Tamil Nadu, India</li>
                    <li>💬 WhatsApp: 24/7</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} GlowCraft. All rights reserved.</span>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Refund Policy</a>
            </div>
        </div>

    </div>
</footer>
