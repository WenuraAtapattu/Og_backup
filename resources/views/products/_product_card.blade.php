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
            @if($product->category)
                <p class="text-sm text-gray-500 mb-2">{{ $product->category->name }}</p>
            @endif
            <div class="flex items-center justify-between">
                <div>
                    @if($product->sale_price && $product->sale_price < $product->price)
                        <span class="text-lg font-bold text-red-600">${{ number_format($product->sale_price, 2) }}</span>
                        <span class="ml-2 text-sm text-gray-500 line-through">${{ number_format($product->price, 2) }}</span>
                    @else
                        <span class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->stock_quantity > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $product->stock_quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                </span>
            </div>
            @if($product->sale_price && $product->sale_price < $product->price)
                <div class="mt-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        {{ round(($product->price - $product->sale_price) / $product->price * 100) }}% OFF
                    </span>
                </div>
            @endif
        </div>
    </a>
</div>
