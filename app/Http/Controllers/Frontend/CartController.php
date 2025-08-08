<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\ProductVariant;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('frontend.cart', compact('cart', 'total'));
    }
    
    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $cart = session('cart', []);
        
        // Calcular preço total do item
        $price = $product->base_price;
        $selectedVariants = [];
        
        // Adicionar preços das variações selecionadas
        if ($request->has("flavor")) {
            $variant = ProductVariant::find($request->flavor);
            if ($variant) {
                $price += $variant->additional_price;
                $selectedVariants["flavor"] = $variant->name;
            }
        } elseif ($request->has("flavors")) {
            $selectedVariants["flavors"] = [];
            foreach ($request->flavors as $flavorId) {
                $variant = ProductVariant::find($flavorId);
                if ($variant) {
                    $price += $variant->additional_price;
                    $selectedVariants["flavors"][] = $variant->name;
                }
            }
        }
        
        if ($request->has('addons')) {
            $selectedVariants['addons'] = [];
            foreach ($request->addons as $addonId) {
                $variant = ProductVariant::find($addonId);
                if ($variant) {
                    $price += $variant->additional_price;
                    $selectedVariants['addons'][] = $variant->name;
                }
            }
        }
        
        if ($request->has('complements')) {
            $selectedVariants['complements'] = [];
            foreach ($request->complements as $complementId) {
                $variant = ProductVariant::find($complementId);
                if ($variant) {
                    $price += $variant->additional_price;
                    $selectedVariants['complements'][] = $variant->name;
                }
            }
        }
        
        if ($request->has('drinks')) {
            $selectedVariants['drinks'] = [];
            foreach ($request->drinks as $drinkId) {
                $variant = ProductVariant::find($drinkId);
                if ($variant) {
                    $price += $variant->additional_price;
                    $selectedVariants['drinks'][] = $variant->name;
                }
            }
        }
        
        // Criar item do carrinho
        $cartItem = [
            'id' => uniqid(),
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_image' => $product->image,
            'price' => $price,
            'quantity' => $request->quantity ?? 1,
            'variants' => $selectedVariants,
            'observations' => $request->observations ?? '',
        ];
        
        $cart[] = $cartItem;
        session(['cart' => $cart]);
        
        return response()->json(['success' => true]);
    }
    
    public function remove($id)
    {
        $cart = session('cart', []);
        $cart = array_filter($cart, function($item) use ($id) {
            return $item['id'] !== $id;
        });
        
        session(['cart' => array_values($cart)]);
        
        return redirect()->route('cart.index')->with('success', 'Item removido do carrinho!');
    }
    
    public function count()
    {
        $cart = session('cart', []);
        return response()->json(['count' => count($cart)]);
    }
}
