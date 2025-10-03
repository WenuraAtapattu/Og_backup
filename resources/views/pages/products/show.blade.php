@extends('layouts.app')

@section('content')
<div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Breadcrumbs -->
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol role="list" class="flex items-center space-x-2 text-sm">
                <li>
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">Home</a>
                </li>
                <li class="flex items-center">
                    <svg class="flex-shrink-0 h-5 w-5 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <a href="{{ route('products') }}" class="ml-2 text-gray-500 hover:text-gray-700">Products</a>
                </li>
                <li class="flex items-center">
                    <svg class="flex-shrink-0 h-5 w-5 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <span class="ml-2 text-gray-700 font-medium">{{ $product->name }}</span>
                </li>
            </ol>
        </nav>

        <!-- Product Details -->
        <div class="lg:grid lg:grid-cols-2 lg:gap-8">
            <!-- Product Images -->
            <div class="mb-8 lg:mb-0">
                <div class="bg-gray-100 rounded-lg overflow-hidden">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/800x800?text=No+Image' }}" alt="{{ $product->name }}" class="w-full h-auto object-cover">
                </div>
            </div>

            <!-- Product Info -->
            <div class="lg:pl-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                
                <div class="flex items-center mb-4">
                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="h-5 w-5 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <span class="ml-2 text-sm text-gray-500">(24 reviews)</span>
                </div>

                <div class="mb-6">
                    @if($product->sale_price && $product->sale_price < $product->price)
                        <div class="flex items-center">
                            <p class="text-3xl font-bold text-gray-900">${{ number_format($product->sale_price, 2) }}</p>
                            <span class="ml-2 text-lg text-gray-500 line-through">${{ number_format($product->price, 2) }}</span>
                            <span class="ml-2 bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF
                            </span>
                        </div>
                    @else
                        <p class="text-3xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                    @endif
                    <p class="mt-1 text-sm text-green-600">
                        @if($product->stock_quantity > 0)
                            In Stock ({{ $product->stock_quantity }} available)
                        @else
                            Out of Stock
                        @endif
                    </p>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900">Description</h3>
                    <div class="mt-2 prose prose-sm text-gray-500">
                        <p>{{ $product->description }}</p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900">Product Details</h3>
                    <div class="mt-2 space-y-2">
                        <p class="text-sm text-gray-500"><span class="font-medium">Category:</span> {{ $product->category->name ?? 'Uncategorized' }}</p>
                        <p class="text-sm text-gray-500"><span class="font-medium">Availability:</span> {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}</p>
                    </div>
                </div>

                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-8">
                    @csrf
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <button type="button" onclick="decrementQuantity()" class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                </svg>
                            </button>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="w-16 text-center border-t border-b border-gray-300 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="button" onclick="incrementQuantity()" class="p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                        <button type="submit" class="flex-1 bg-blue-600 border border-transparent rounded-md py-3 px-8 flex items-center justify-center text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Add to cart
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">You may also like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <div class="group relative bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg transition-shadow duration-200">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                        <img src="{{ $relatedProduct->image ?? 'https://via.placeholder.com/300x300?text=No+Image' }}" alt="{{ $relatedProduct->name }}" class="h-full w-full object-cover object-center group-hover:opacity-75">
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm text-gray-700">
                            <a href="{{ route('products.show', $relatedProduct->slug) }}">
                                <span aria-hidden="true" class="absolute inset-0"></span>
                                {{ $relatedProduct->name }}
                            </a>
                        </h3>
                        <div class="mt-2 flex justify-between items-center">
                            <p class="text-sm font-medium text-gray-900">
                                @if($relatedProduct->sale_price && $relatedProduct->sale_price < $relatedProduct->price)
                                    ${{ number_format($relatedProduct->sale_price, 2) }}
                                    <span class="text-xs text-gray-500 line-through ml-1">${{ number_format($relatedProduct->price, 2) }}</span>
                                @else
                                    ${{ number_format($relatedProduct->price, 2) }}
                                @endif
                            </p>
                                                </div>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@push('scripts')
<script>
    function incrementQuantity() {
        const quantityInput = document.getElementById('quantity');
        const max = parseInt(quantityInput.max);
        const current = parseInt(quantityInput.value);
        if (current < max) {
            quantityInput.value = current + 1;
        }
    }

    function decrementQuantity() {
        const quantityInput = document.getElementById('quantity');
        const min = parseInt(quantityInput.min);
        const current = parseInt(quantityInput.value);
        if (current > min) {
            quantityInput.value = current - 1;
        }
    }
</script>
@endpush

@endsection
