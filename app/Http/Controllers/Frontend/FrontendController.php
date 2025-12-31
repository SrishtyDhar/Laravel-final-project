<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product\Product;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    // Index
    public function index(){
        return view('welcome');
    }
    // Shop
    public function shop() {
        $products = Product::with('images')->get();
        
        return view('frontend.shop', compact('products'));
    }
    public function productDetails(){
        return view('frontend.product-details');
    }
}
