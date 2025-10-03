@extends('layouts.main')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-gray-900">
        <div class="absolute inset-0">
            <img class="object-cover w-full h-full opacity-50" src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Gym Equipment">
            <div class="absolute inset-0 bg-gray-900 mix-blend-multiply" aria-hidden="true"></div>
        </div>
        <div class="relative px-4 py-24 mx-auto max-w-7xl sm:py-32 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">Premium Gym Equipment</h1>
            <p class="mt-6 max-w-3xl text-xl text-gray-300">Transform your fitness journey with our high-quality gym equipment. Built to last, designed for performance.</p>
            <div class="mt-10">
                <a href="{{ route('products') }}" class="inline-block px-8 py-3 font-medium text-white bg-blue-600 rounded-md border border-transparent hover:bg-blue-700">Shop Now</a>
            </div>
        </div>
    </div>

    <!-- Featured Categories -->
    <div class="py-12 bg-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <h2 class="mb-8 text-2xl font-extrabold text-gray-900">Shop by Category</h2>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach($categories as $category)
                <a href="{{ route('products', ['category' => $category->slug]) }}" class="relative group">
                    <div class="overflow-hidden w-full bg-gray-200 rounded-md min-h-80 aspect-w-1 aspect-h-1 group-hover:opacity-75 lg:h-80 lg:aspect-none">
                        <img src="{{ $category->image ?? 'https://via.placeholder.com/300x300' }}" alt="{{ $category->name }}" class="object-cover object-center w-full h-full lg:w-full lg:h-full">
                    </div>
                    <div class="flex justify-between mt-4">
                        <div>
                            <h3 class="text-sm text-gray-700">{{ $category->name }}</h3>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0)
    <div class="py-12 bg-gray-50">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-extrabold text-gray-900">Featured Products</h2>
            </div>
            <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @foreach($featuredProducts as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- All Products -->
    <div class="py-12 bg-white">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-extrabold text-gray-900">All Products</h2>
                <a href="{{ route('products') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500">
                    View all products<span aria-hidden="true"> &rarr;</span>
                </a>
            </div>
            @if($allProducts->count() > 0)
                <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                    @foreach($allProducts as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                @if($allProducts->hasPages())
                    <div class="mt-8">
                        {{ $allProducts->links() }}
                    </div>
                @endif
            @else
                <p class="text-gray-500">No products found.</p>
            @endif
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-blue-700">
        <div class="px-4 py-16 mx-auto max-w-2xl text-center sm:py-20 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="block">Ready to transform your fitness?</span>
                <span class="block">Start shopping our collection today.</span>
            </h2>
            <a href="{{ route('products') }}" class="inline-flex justify-center items-center px-5 py-3 mt-8 w-full text-base font-medium text-blue-600 bg-white rounded-md border border-transparent hover:bg-blue-50 sm:w-auto">
                View All Products
            </a>
        </div>
    </div>
@endsection
