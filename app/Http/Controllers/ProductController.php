<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function getAllProducts(): array
    {
        return [
            ['id'=>1,'name'=>'Open Sign - Cyan','preview'=>'OPEN','font'=>'Orbitron','color'=>'#00f5c8','glow_bg'=>'rgba(0,245,200,0.15)','size'=>'18"×8"','material'=>'Acrylic','price'=>2999,'badge'=>'🔥 Best Seller','category'=>'business'],
            ['id'=>2,'name'=>'Coffee Script','preview'=>'Coffee','font'=>'Dancing Script','color'=>'#ffd700','glow_bg'=>'rgba(255,215,0,0.12)','size'=>'24"×12"','material'=>'Acrylic','price'=>3499,'badge'=>'⭐ Popular','category'=>'business'],
            ['id'=>3,'name'=>'Good Vibes','preview'=>'Good Vibes','font'=>'Pacifico','color'=>'#ff4bc8','glow_bg'=>'rgba(255,75,200,0.12)','size'=>'20"×8"','material'=>'Acrylic','price'=>2799,'badge'=>'💕 Trending','category'=>'home-decor'],
            ['id'=>4,'name'=>'Bar Sign - Blue','preview'=>'BAR','font'=>'Bebas Neue','color'=>'#00d4ff','glow_bg'=>'rgba(0,212,255,0.12)','size'=>'12"×6"','material'=>'Acrylic','price'=>1999,'badge'=>'🍸 New','category'=>'business'],
            ['id'=>5,'name'=>'Mr & Mrs Wedding','preview'=>'Mr & Mrs','font'=>'Dancing Script','color'=>'#ff4bc8','glow_bg'=>'rgba(255,75,200,0.12)','size'=>'30"×10"','material'=>'Acrylic','price'=>4999,'badge'=>'💍 Wedding','category'=>'wedding'],
            ['id'=>6,'name'=>'Just Married','preview'=>'Just Married','font'=>'Satisfy','color'=>'#ffd700','glow_bg'=>'rgba(255,215,0,0.12)','size'=>'28"×10"','material'=>'Acrylic','price'=>4499,'badge'=>'💒 Wedding','category'=>'wedding'],
            ['id'=>7,'name'=>'Happy Birthday','preview'=>'Happy Bday!','font'=>'Pacifico','color'=>'#7b61ff','glow_bg'=>'rgba(123,97,255,0.12)','size'=>'24"×10"','material'=>'Acrylic','price'=>2499,'badge'=>'🎂 Events','category'=>'events'],
            ['id'=>8,'name'=>'Home Sweet Home','preview'=>'Home Sweet Home','font'=>'Dancing Script','color'=>'#39ff14','glow_bg'=>'rgba(57,255,20,0.12)','size'=>'30"×8"','material'=>'Acrylic','price'=>3299,'badge'=>'🏠 Decor','category'=>'home-decor'],
        ];
    }

    public function index()
    {
        $products = $this->getAllProducts();

        return view('pages.products', compact('products'));
    }

    public function show(int $id)
    {
        $product = collect($this->getAllProducts())->firstWhere('id', $id);

        abort_if(!$product, 404);

        return view('pages.product-detail', compact('product'));
    }
}
