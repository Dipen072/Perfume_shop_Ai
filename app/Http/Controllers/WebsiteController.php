<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class WebsiteController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('status', 1)->latest()->take(8)->get();
        $categories = Category::where('status', 1)->get();
        return view('website.index', compact('featuredProducts', 'categories'));
    }

    public function shop()
    {
        $products = Product::where('status', 1)->latest()->paginate(12);
        return view('website.shop', compact('products'));
    }

    public function categories()
    {
        $categories = Category::where('status', 1)->get();
        return view('website.categories', compact('categories'));
    }

    public function productDetails($slug)
    {
        $product = Product::where('slug', $slug)->where('status', 1)->firstOrFail();
        
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->where('status', 1)
                                  ->take(4)
                                  ->get();
                                  
        return view('website.product-details', compact('product', 'relatedProducts'));
    }
}
