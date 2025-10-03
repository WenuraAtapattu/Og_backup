<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'sale_price' => 'nullable|numeric|min:0.01|lt:price',
            'stock_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Set default values if not provided
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['sku'] = 'PROD-' . strtoupper(uniqid());

        DB::beginTransaction();
        try {
            // Handle main image upload
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('products', 'public');
            }

            // Handle gallery uploads
            $galleryPaths = [];
            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {
                    $galleryPaths[] = $image->store('products/gallery', 'public');
                }
                $validated['gallery'] = json_encode($galleryPaths);
            }

            // Create the product
            Product::create($validated);

            DB::commit();
            return redirect()->route('admin.products.index')
                ->with('success', 'Product created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating product: ' . $e->getMessage());
            
            // Clean up any uploaded files if there was an error
            if (isset($validated['image']) && Storage::disk('public')->exists($validated['image'])) {
                Storage::disk('public')->delete($validated['image']);
            }
            if (!empty($galleryPaths)) {
                foreach ($galleryPaths as $path) {
                    if (Storage::disk('public')->exists($path)) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }
            
            return back()->withInput()
                ->with('error', 'Error creating product: ' . $e->getMessage());
        }
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'sale_price' => 'nullable|numeric|min:0.01|lt:price',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'required|boolean',
            'is_featured' => 'boolean',
            'category_id' => 'required|exists:categories,id',
            'deleted_gallery' => 'nullable|array',
            'deleted_gallery.*' => 'string',
        ];

        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            // Handle main image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $validated['image'] = $request->file('image')->store('products', 'public');
            } else {
                unset($validated['image']); // Remove from validated to prevent null override
            }

            // Handle gallery updates
            $gallery = $product->gallery ? json_decode($product->gallery, true) : [];
            
            // Remove deleted gallery items
            if (!empty($request->deleted_gallery)) {
                foreach ($request->deleted_gallery as $deletedImage) {
                    if (($key = array_search($deletedImage, $gallery)) !== false) {
                        if (Storage::disk('public')->exists($deletedImage)) {
                            Storage::disk('public')->delete($deletedImage);
                        }
                        unset($gallery[$key]);
                    }
                }
            }

            // Add new gallery items
            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $image) {
                    $gallery[] = $image->store('products/gallery', 'public');
                }
            }

            $validated['gallery'] = !empty($gallery) ? json_encode(array_values($gallery)) : null;

            // Handle sale price (set to null if empty)
            if (empty($validated['sale_price'])) {
                $validated['sale_price'] = null;
            }

            $product->update($validated);
            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating product: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Error updating product: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        DB::beginTransaction();
        try {
            // Delete product image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            // Delete gallery images if they exist
            if ($product->gallery) {
                $gallery = json_decode($product->gallery, true);
                foreach ($gallery as $image) {
                    if (Storage::disk('public')->exists($image)) {
                        Storage::disk('public')->delete($image);
                    }
                }
            }
            
            $product->delete();
            DB::commit();

            return redirect()->route('admin.products.index')
                ->with('success', 'Product deleted successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting product: ' . $e->getMessage());
            
            return back()
                ->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    // AJAX method to check if slug is available
    public function checkSlug(Request $request)
    {
        $slug = Str::slug($request->name);
        $exists = Product::where('slug', $slug)->exists();
        
        return response()->json([
            'slug' => $slug,
            'exists' => $exists
        ]);
    }
}