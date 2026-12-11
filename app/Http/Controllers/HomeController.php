<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $bestSellers = [
            [
                'id'       => 1,
                'name'     => 'Open Sign - Classic Cyan',
                'preview'  => 'OPEN',
                'font'     => 'Orbitron',
                'color'    => '#00f5c8',
                'glow_bg'  => 'rgba(0,245,200,0.15)',
                'size'     => 'Medium (18"×8")',
                'price'    => 2999,
                'badge'    => '🔥 Best Seller',
            ],
            [
                'id'       => 2,
                'name'     => 'Coffee Script - Gold',
                'preview'  => 'Coffee',
                'font'     => 'Dancing Script',
                'color'    => '#ffd700',
                'glow_bg'  => 'rgba(255,215,0,0.12)',
                'size'     => 'Large (24"×12")',
                'price'    => 3499,
                'badge'    => '⭐ Popular',
            ],
            [
                'id'       => 3,
                'name'     => 'Good Vibes - Pink',
                'preview'  => 'Good Vibes',
                'font'     => 'Pacifico',
                'color'    => '#ff4bc8',
                'glow_bg'  => 'rgba(255,75,200,0.12)',
                'size'     => 'Medium (20"×8")',
                'price'    => 2799,
                'badge'    => '💕 Trending',
            ],
            [
                'id'       => 4,
                'name'     => 'Bar Sign - Ice Blue',
                'preview'  => 'BAR',
                'font'     => 'Bebas Neue',
                'color'    => '#00d4ff',
                'glow_bg'  => 'rgba(0,212,255,0.12)',
                'size'     => 'Small (12"×6")',
                'price'    => 1999,
                'badge'    => '🍸 New',
            ],
        ];

        $testimonials = [
            [
                'quote'    => 'Got the Open sign for my salon. Customers love it! The glow is absolutely stunning even from 50 feet away.',
                'name'     => 'Divya Krishnan',
                'role'     => 'Salon Owner, Chennai',
                'initials' => 'DK',
                'color'    => '#00f5c8',
            ],
            [
                'quote'    => 'Ordered a custom wedding sign with our names. It was the most talked about decoration at our reception!',
                'name'     => 'Arjun & Meera',
                'role'     => 'Wedding Client, Coimbatore',
                'initials' => 'AM',
                'color'    => '#ff4bc8',
            ],
            [
                'quote'    => 'The quality is incredible. 8 months running 24/7 and it still glows perfectly. Worth every rupee.',
                'name'     => 'Suresh Babu',
                'role'     => 'Restaurant Owner, Madurai',
                'initials' => 'SB',
                'color'    => '#ffd700',
            ],
        ];

        return view('pages.home', compact('bestSellers', 'testimonials'));
    }
}
