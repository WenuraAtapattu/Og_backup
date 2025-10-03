@extends('layouts.app')

@section('content')
<div class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Our Products</h1>
            
            <!-- Category Filter -->
            @if(isset($categories) && $categories->count() > 0)
                <div class="flex space-x-2">
                    <a href="{{ route('products') }}" 
                       class="px-3 py-1 rounded-full text-sm {{ !request('category') ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700' }}">
                        All
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('products', ['category' => $category->slug]) }}" 
                           class="px-3 py-1 rounded-full text-sm {{ request('category') === $category->slug ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                <p class="mt-1 text-sm text-gray-500">Check back later for new products.</p>
                <div class="mt-6">
                    <a href="{{ route('products') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        View all products
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
