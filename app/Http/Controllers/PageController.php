<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the home page.
     */
    public function home()
    {
        // Get featured products
        $featuredProducts = Product::where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();
            
        // Get all active products (excluding featured ones that are already shown)
        $allProducts = Product::where('is_active', true)
            ->where('is_featured', false)
            ->latest()
            ->paginate(12);
        
        // Get active categories
        $categories = Category::where('is_active', true)
            ->orderBy('order')
            ->take(8)
            ->get();
            
        return view('pages.home', compact('featuredProducts', 'allProducts', 'categories'));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // Here you would typically send an email or save the message
        // For now, we'll just return a success message
        return redirect()->route('contact')
            ->with('success', 'Thank you for your message. We will get back to you soon!');
    }

    /**
     * Display a listing of products.
     */
    public function products()
    {
        $products = Product::where('is_active', true)
            ->latest()
            ->paginate(12);
            
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('pages.products.index', compact('products', 'categories'));
    }

    /**
     * Display the specified product.
     */
    public function showProduct(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('pages.products.show', compact('product', 'relatedProducts'));
    }
}