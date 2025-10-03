@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-2 lg:gap-12">
            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Order Summary</h2>
                
                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <ul class="divide-y divide-gray-200">
                        @foreach($cart as $id => $item)
                            <li class="p-4 flex items-center">
                                <div class="flex-shrink-0">
                                    @if($item['image'])
                                        <img class="w-20 h-20 rounded-md object-cover" 
                                             src="{{ asset('storage/' . $item['image']) }}" 
                                             alt="{{ $item['name'] }}">
                                    @else
                                        <div class="w-20 h-20 rounded-md bg-gray-200 flex items-center justify-center">
                                            <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4 flex-1">
                                    <div class="flex justify-between text-base font-medium text-gray-900">
                                        <h3>{{ $item['name'] }}</h3>
                                        <p class="ml-4">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    </div>
                                    <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                    <p class="text-sm text-gray-500">${{ number_format($item['price'], 2) }} each</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    
                    <div class="border-t border-gray-200 p-4">
                        <div class="flex justify-between text-base font-medium text-gray-900 mb-2">
                            <p>Subtotal</p>
                            <p>${{ number_format($total, 2) }}</p>
                        </div>
                        <div class="flex justify-between text-base font-medium text-gray-900 mb-2">
                            <p>Tax (10%)</p>
                            <p>${{ number_format($total * 0.1, 2) }}</p>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-gray-900 pt-4 border-t border-gray-200">
                            <p>Total</p>
                            <p>${{ number_format($total * 1.1, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Checkout Form -->
            <div class="mt-10 lg:mt-0 lg:col-span-1">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Shipping & Payment</h2>
                
                <form action="{{ route('cart.process-checkout') }}" method="POST" class="bg-white shadow overflow-hidden sm:rounded-lg p-6">
                    @csrf
                    
                    <!-- Shipping Information -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Shipping Information</h3>
                        
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <label for="shipping_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" name="shipping_name" id="shipping_name" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-3">
                                <label for="shipping_email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="shipping_email" id="shipping_email" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label for="shipping_phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="tel" name="shipping_phone" id="shipping_phone" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label for="shipping_address" class="block text-sm font-medium text-gray-700">Address</label>
                                <input type="text" name="shipping_address" id="shipping_address" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="shipping_city" class="block text-sm font-medium text-gray-700">City</label>
                                <input type="text" name="shipping_city" id="shipping_city" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="shipping_state" class="block text-sm font-medium text-gray-700">State/Province</label>
                                <input type="text" name="shipping_state" id="shipping_state" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="shipping_zip" class="block text-sm font-medium text-gray-700">ZIP/Postal Code</label>
                                <input type="text" name="shipping_zip" id="shipping_zip" required
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-3">
                                <label for="shipping_country" class="block text-sm font-medium text-gray-700">Country</label>
                                <select name="shipping_country" id="shipping_country" required
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">Select a country</option>
                                    <option value="US">United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                    <option value="PH">Philippines</option>
                                    <option value="LK" selected>Sri Lanka</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="billing_same" name="billing_same" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" checked>
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="billing_same" class="font-medium text-gray-700">Billing address is the same as shipping</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Billing Information (initially hidden) -->
                    <div id="billing-address" class="mb-8 hidden">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Billing Information</h3>
                        
                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <label for="billing_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" name="billing_name" id="billing_name"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-3">
                                <label for="billing_email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="billing_email" id="billing_email"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label for="billing_phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="tel" name="billing_phone" id="billing_phone"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-6">
                                <label for="billing_address" class="block text-sm font-medium text-gray-700">Address</label>
                                <input type="text" name="billing_address" id="billing_address"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="billing_city" class="block text-sm font-medium text-gray-700">City</label>
                                <input type="text" name="billing_city" id="billing_city"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="billing_state" class="block text-sm font-medium text-gray-700">State/Province</label>
                                <input type="text" name="billing_state" id="billing_state"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-2">
                                <label for="billing_zip" class="block text-sm font-medium text-gray-700">ZIP/Postal Code</label>
                                <input type="text" name="billing_zip" id="billing_zip"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            
                            <div class="sm:col-span-3">
                                <label for="billing_country" class="block text-sm font-medium text-gray-700">Country</label>
                                <select name="billing_country" id="billing_country"
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">Select a country</option>
                                    <option value="US">United States</option>
                                    <option value="CA">Canada</option>
                                    <option value="UK">United Kingdom</option>
                                    <option value="AU">Australia</option>
                                    <option value="PH">Philippines</option>
                                    <option value="LK" selected>Sri Lanka</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="mb-8">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Method</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input id="payment_cod" name="payment_method" type="radio" value="cod" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300" checked>
                                <label for="payment_cod" class="ml-3 block text-sm font-medium text-gray-700">
                                    Cash on Delivery (COD)
                                </label>
                            </div>
                            
                            <div class="flex items-center">
                                <input id="payment_card" name="payment_method" type="radio" value="card" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                <label for="payment_card" class="ml-3 block text-sm font-medium text-gray-700">
                                    Credit/Debit Card
                                </label>
                            </div>
                            
                            <div class="flex items-center">
                                <input id="payment_paypal" name="payment_method" type="radio" value="paypal" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300">
                                <label for="payment_paypal" class="ml-3 block text-sm font-medium text-gray-700">
                                    PayPal
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Terms and Conditions -->
                    <div class="mb-6">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="terms" name="terms" type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded" required>
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="terms" class="font-medium text-gray-700">I agree to the <a href="#" class="text-blue-600 hover:text-blue-500">Terms and Conditions</a></label>
                                <p class="text-gray-500">You need to agree to the terms and conditions before proceeding.</p>
                                @error('terms')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button type="submit" class="w-full bg-blue-600 border border-transparent rounded-md shadow-sm py-3 px-4 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Place Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Toggle billing address fields
    document.getElementById('billing_same').addEventListener('change', function() {
        const billingAddress = document.getElementById('billing-address');
        if (this.checked) {
            billingAddress.classList.add('hidden');
            // Clear required attributes when hidden
            document.querySelectorAll('#billing-address [required]').forEach(function(element) {
                element.removeAttribute('required');
            });
        } else {
            billingAddress.classList.remove('hidden');
            // Add required attributes when visible
            document.querySelectorAll('#billing-address input, #billing-address select').forEach(function(element) {
                element.setAttribute('required', 'required');
            });
        }
    });
    
    // Copy shipping to billing when checkbox is checked
    document.getElementById('billing_same').addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('billing_name').value = document.getElementById('shipping_name').value;
            document.getElementById('billing_email').value = document.getElementById('shipping_email').value;
            document.getElementById('billing_phone').value = document.getElementById('shipping_phone').value;
            document.getElementById('billing_address').value = document.getElementById('shipping_address').value;
            document.getElementById('billing_city').value = document.getElementById('shipping_city').value;
            document.getElementById('billing_state').value = document.getElementById('shipping_state').value;
            document.getElementById('billing_zip').value = document.getElementById('shipping_zip').value;
            document.getElementById('billing_country').value = document.getElementById('shipping_country').value;
        }
    });
    
    // Auto-fill billing address when shipping fields change and checkbox is checked
    const shippingFields = ['name', 'email', 'phone', 'address', 'city', 'state', 'zip', 'country'];
    shippingFields.forEach(function(field) {
        const shippingField = document.getElementById('shipping_' + field);
        const billingField = document.getElementById('billing_' + field);
        
        if (shippingField && billingField) {
            shippingField.addEventListener('change', function() {
                if (document.getElementById('billing_same').checked) {
                    billingField.value = this.value;
                }
            });
        }
    });
</script>
@endpush
@endsection
