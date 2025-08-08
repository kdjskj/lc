<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductVariant;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['category', 'variants' => function($query) {
            $query->where('active', true);
        }])->findOrFail($id);
        
        $flavors = $product->variants->where('type', 'flavor');
        $addons = $product->variants->where('type', 'addon');
        $complements = $product->variants->where('type', 'complement');
        $drinks = $product->variants->where('type', 'drink');
        
        return view('frontend.product', compact('product', 'flavors', 'addons', 'complements', 'drinks'));
    }
}
