@extends('admin.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-200 sm:flex sm:items-center sm:justify-between">
            <h2 class="text-2xl font-semibold text-gray-800">Edit Product</h2>
            <div class="mt-3 sm:mt-0 sm:ml-4 flex items-center space-x-1.5">
                <a href="{{ route('admin.products.index') }}" 
                   class="inline-flex items-center px-2.5 py-1 border border-gray-300 text-xs font-medium rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-offset-0 focus:ring-blue-400 transition-colors">
                    Cancel
                </a>
                <button type="submit" form="product-form" 
                        class="inline-flex items-center px-2.5 py-1 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-1 focus:ring-offset-0 focus:ring-blue-400 transition-colors">
                    Save
                </button>
            </div>
        </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 m-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 m-4" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="product-form" action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Basic Information Card -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Product Information</h3>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">Basic details about the product.</p>
                            </div>
                            <div class="px-4 py-5 sm:p-6 space-y-6">
                                <div class="grid grid-cols-1 gap-y-6 gap-x-4">
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" 
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                               required>
                                    </div>

                                    <div>
                                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">URL Slug <span class="text-red-500">*</span></label>
                                        <div class="mt-1 flex rounded-md shadow-sm">
                                            <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">
                                                {{ url('/products/') }}/
                                            </span>
                                            <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug) }}" 
                                                   class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-r-md border-gray-300 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                   required>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                        <textarea name="description" id="description" rows="4"
                                                  class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('description', $product->description) }}</textarea>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Pricing & Inventory Card -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Pricing & Inventory</h3>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">Set your pricing and stock information.</p>
                            </div>
                            <div class="px-4 py-5 sm:p-6">
                                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                                    <div>
                                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price <span class="text-red-500">*</span></label>
                                        <div class="mt-1 relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 text-sm">$</span>
                                            </div>
                                            <input type="number" name="price" id="price" step="0.01" min="0" 
                                                   value="{{ old('price', $product->price) }}"
                                                   class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md"
                                                   required>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="sale_price" class="block text-sm font-medium text-gray-700 mb-1">Sale Price</label>
                                        <div class="mt-1 relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 text-sm">$</span>
                                            </div>
                                            <input type="number" name="sale_price" id="sale_price" step="0.01" min="0" 
                                                   value="{{ old('sale_price', $product->sale_price) }}"
                                                   class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-7 pr-12 sm:text-sm border-gray-300 rounded-md">
                                        </div>
                                    </div>

<div>
                                        <label for="stock_quantity" class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                                        <input type="number" name="stock_quantity" id="stock_quantity" min="0" 
                                               value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Status -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Status</h3>
                            </div>
                            <div class="px-4 py-5 sm:p-6">
                                <div class="space-y-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" name="is_active" id="is_active" 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                               {{ $product->is_active ? 'checked' : '' }}>
                                        <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                            Active
                                        </label>
                                    </div>
                                    
                                    <div class="flex items-center">
                                        <input type="checkbox" name="is_featured" id="is_featured" 
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                               {{ $product->is_featured ? 'checked' : '' }}>
                                        <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                                            Featured Product
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Image -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Product Image</h3>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">Main product image.</p>
                            </div>
                            <div class="px-4 py-5 sm:p-6">
                                <div class="flex items-center">
                                    <div class="w-32 h-32 rounded-md overflow-hidden bg-gray-100 flex-shrink-0">
                                        <img src="{{ $product->image ?: 'https://via.placeholder.com/300x300?text=No+Image' }}" 
                                             alt="{{ $product->name }}" 
                                             id="image-preview" 
                                             class="w-full h-full object-cover">
                                    </div>
                                    <div class="ml-4">
                                        <input type="file" 
                                               name="image" 
                                               id="image" 
                                               class="hidden" 
                                               onchange="previewImage(this, 'image-preview')">
                                        <label for="image" 
                                               class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Change
                                        </label>
                                        <p class="mt-2 text-xs text-gray-500">
                                            JPG, PNG, or WebP (Max: 2MB)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Gallery -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Product Gallery</h3>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">Additional product images.</p>
                            </div>
                            <div class="px-4 py-5 sm:p-6">
                                <div class="space-y-4">
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4" id="gallery-preview">
                                        @php
                                            $gallery = $product->gallery ? json_decode($product->gallery, true) : [];
                                        @endphp
                                        
                                        @if(!empty($gallery))
                                            @foreach($gallery as $index => $image)
                                                <div class="relative group">
                                                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-md bg-gray-200">
                                                        <img src="{{ $image }}" 
                                                             alt="Gallery image {{ $index + 1 }}" 
                                                             class="h-full w-full object-cover object-center">
                                                    </div>
                                                    <button type="button" 
                                                            onclick="removeGalleryImage(this, {{ $index }})"
                                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                        ×
                                                    </button>
                                                    <input type="hidden" name="gallery[]" value="{{ $image }}">
                                                </div>
                                            @endforeach
                                        @endif
                                        
                                        <div class="aspect-w-1 aspect-h-1 w-full">
                                            <div class="h-full border-2 border-dashed border-gray-300 rounded-md flex flex-col items-center justify-center cursor-pointer hover:border-gray-400"
                                                 onclick="document.getElementById('gallery-upload').click()">
                                                <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                </svg>
                                                <p class="mt-1 text-xs text-gray-500 text-center px-2">Add Image</p>
                                            </div>
                                            <input type="file" 
                                                   id="gallery-upload" 
                                                   name="gallery_new[]" 
                                                   class="hidden" 
                                                   multiple 
                                                   onchange="handleGalleryUpload(this, 'gallery-preview')">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">Category</h3>
                                <p class="mt-1 max-w-2xl text-sm text-gray-500">Select a category for this product.</p>
                            </div>
                            <div class="px-4 py-5 sm:p-6">
                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                                    <select name="category_id" id="category_id" 
                                            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
                                            required>
                                        <option value="">Select a category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-generate slug from product name
    document.getElementById('name').addEventListener('input', function() {
        const slug = this.value
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/(^-|-$)/g, '');
        document.getElementById('slug').value = slug;
    });

    // Image preview
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        const file = input.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
        }

        if (file) {
            reader.readAsDataURL(file);
        }
    }

    // Handle gallery uploads
    function handleGalleryUpload(input, previewContainerId) {
        const previewContainer = document.getElementById(previewContainerId);
        const files = input.files;
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'relative group';
                previewItem.innerHTML = `
                    <img src="${e.target.result}" 
                         alt="Gallery preview" 
                         class="w-full h-24 object-cover rounded-md">
                    <button type="button" 
                            onclick="this.parentElement.remove()"
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600">
                        ×
                    </button>
                    <input type="hidden" name="gallery[]" value="${e.target.result}">
                `;
                
                // Insert before the upload button
                const uploadButton = previewContainer.querySelector('.border-dashed');
                previewContainer.insertBefore(previewItem, uploadButton);
            }
            
            reader.readAsDataURL(file);
        }
        
        // Reset the input to allow selecting the same file again
        input.value = '';
    }

    // Remove gallery image
    function removeGalleryImage(button, index) {
        if (confirm('Are you sure you want to remove this image?')) {
            const galleryInputs = document.querySelectorAll('input[name="gallery[]"]');
            if (galleryInputs[index]) {
                galleryInputs[index].name = 'deleted_gallery[]';
                button.closest('.relative').style.display = 'none';
            }
        }
    }
</script>
@endpush
