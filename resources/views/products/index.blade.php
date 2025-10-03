<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Our Products') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Featured Products Section -->
            @php
                $featuredProducts = \App\Models\Product::where('is_active', true)
                    ->where('is_featured', true)
                    ->latest()
                    ->take(3)
                    ->get();
            @endphp

            @if($featuredProducts->count() > 0)
                <div class="mb-16">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Featured Products</h2>
                        <a href="#all-products" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            View all products
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($featuredProducts as $product)
                            @include('products._product_card', ['product' => $product])
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- All Products Section -->
            <div id="all-products">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">All Products</h2>
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                <a href="{{ route('products.show', $product) }}" class="block">
                                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-48 object-cover">
                                        @else
                                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                                <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="text-lg font-medium text-gray-900 mb-1">{{ $product->name }}</h3>
                                        <p class="text-sm text-gray-500 mb-2">{{ $product->category->name }}</p>
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <span class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                                @if($product->sale_price && $product->sale_price < $product->price)
                                                    <span class="ml-2 text-sm text-gray-500 line-through">${{ number_format($product->price, 2) }}</span>
                                                    <span class="ml-2 px-2 py-1 text-xs font-semibold text-white bg-red-500 rounded-full">
                                                        {{ round(($product->price - $product->sale_price) / $product->price * 100) }}% OFF
                                                    </span>
                                                @endif
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock_quantity > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if($products->hasPages())
                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-12 bg-white rounded-lg shadow-sm p-6">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900">No products available</h3>
                        <p class="mt-1 text-sm text-gray-500">Check back later for new arrivals.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    </div>
</div>
</x-app-layout>
