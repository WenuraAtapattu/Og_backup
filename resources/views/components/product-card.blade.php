@props(['product'])

<div class="relative group">
    <div class="overflow-hidden w-full bg-gray-200 rounded-md min-h-80 aspect-w-1 aspect-h-1 group-hover:opacity-75 lg:h-80 lg:aspect-none">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->name }}" 
                 class="object-cover object-center w-full h-full lg:w-full lg:h-full">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        @endif
        
        @if($product->is_featured)
            <span class="absolute top-2 right-2 px-2 py-1 text-xs font-bold text-white bg-yellow-500 rounded-full">
                Featured
            </span>
        @endif
        
        @if($product->sale_price)
            <span class="absolute top-2 left-2 px-2 py-1 text-xs font-bold text-white bg-red-500 rounded-full">
                Sale
            </span>
        @endif
    </div>
    
    <div class="flex flex-col justify-between mt-4">
        <div>
            <h3 class="text-sm font-medium text-gray-900">
                <a href="{{ route('products.show', $product->slug) }}">
                    <span aria-hidden="true" class="absolute inset-0"></span>
                    {{ $product->name }}
                </a>
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                {{ $product->category->name ?? 'Uncategorized' }}
            </p>
        </div>
        <div class="mt-2">
            @if($product->sale_price)
                <p class="text-sm text-gray-500 line-through">
                    ${{ number_format($product->price, 2) }}
                </p>
                <p class="text-base font-medium text-red-600">
                    ${{ number_format($product->sale_price, 2) }}
                </p>
            @else
                <p class="text-base font-medium text-gray-900">
                    ${{ number_format($product->price, 2) }}
                </p>
            @endif
        </div>
    </div>
    
    <div class="mt-4">
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="w-full flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Add to cart
            </button>
        </form>
    </div>
</div>
