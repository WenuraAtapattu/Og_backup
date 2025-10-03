<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        // Calculate total
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Product $product, Request $request)
    {
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->sale_price ?? $product->price,
                'quantity' => $quantity,
                'image' => $product->image,
                'slug' => $product->slug
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
            
            return response()->json([
                'success' => true,
                'message' => 'Cart updated successfully',
                'cart' => $cart
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Product not found in cart'
        ], 404);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            
            return redirect()->route('cart.index')
                ->with('success', 'Product removed from cart');
        }

        return redirect()->route('cart.index')
            ->with('error', 'Product not found in cart');
    }

    public function clear()
    {
        session()->forget('cart');
        
        return redirect()->route('cart.index')
            ->with('success', 'Cart cleared successfully');
    }

    /**
     * Show the checkout form.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty. Please add some products before checkout.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.checkout', compact('cart', 'total'));
    }

    /**
     * Process the checkout.
     */
    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty. Please add some products before checkout.');
        }

        $user = Auth::user();
        
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'shipping_country' => 'required|string|max:100',
            'billing_same' => 'nullable|boolean',
            'billing_name' => 'required_if:billing_same,null|string|max:255|nullable',
            'billing_email' => 'required_if:billing_same,null|email|max:255|nullable',
            'billing_phone' => 'required_if:billing_same,null|string|max:20|nullable',
            'billing_address' => 'required_if:billing_same,null|string|max:500|nullable',
            'billing_city' => 'required_if:billing_same,null|string|max:100|nullable',
            'billing_state' => 'required_if:billing_same,null|string|max:100|nullable',
            'billing_zip' => 'required_if:billing_same,null|string|max:20|nullable',
            'billing_country' => 'required_if:billing_same,null|string|max:100|nullable',
            'payment_method' => 'required|in:cod,card,paypal',
            'terms' => 'accepted',
        ]);

        // Calculate total
        $subtotal = 0;
        $taxRate = 0.1; // 10% tax rate
        
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $tax = $subtotal * $taxRate;
        $total = $subtotal + $tax;

        DB::beginTransaction();
        
        try {
            // Create order
            $order = new Order();
            $order->user_id = $user ? $user->id : null;
            $order->order_number = 'ORD-' . strtoupper(Str::random(10));
            $order->status = 'pending';
            $order->payment_status = 'pending';
            $order->payment_method = $request->payment_method;
            
            // Shipping details
            $order->shipping_name = $request->shipping_name;
            $order->shipping_email = $request->shipping_email;
            $order->shipping_phone = $request->shipping_phone;
            $order->shipping_address = $request->shipping_address;
            $order->shipping_city = $request->shipping_city;
            $order->shipping_state = $request->shipping_state;
            $order->shipping_zip = $request->shipping_zip;
            $order->shipping_country = $request->shipping_country;
            
            // Billing details
            if ($request->billing_same) {
                $order->billing_name = $request->shipping_name;
                $order->billing_email = $request->shipping_email;
                $order->billing_phone = $request->shipping_phone;
                $order->billing_address = $request->shipping_address;
                $order->billing_city = $request->shipping_city;
                $order->billing_state = $request->shipping_state;
                $order->billing_zip = $request->shipping_zip;
                $order->billing_country = $request->shipping_country;
            } else {
                $order->billing_name = $request->billing_name;
                $order->billing_email = $request->billing_email;
                $order->billing_phone = $request->billing_phone;
                $order->billing_address = $request->billing_address;
                $order->billing_city = $request->billing_city;
                $order->billing_state = $request->billing_state;
                $order->billing_zip = $request->billing_zip;
                $order->billing_country = $request->billing_country;
            }
            
            // Order amounts
            $order->subtotal = $subtotal;
            $order->tax = $tax;
            $order->total = $total;
            $order->save();
            
            // Create order items
            foreach ($cart as $id => $item) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $id;
                $orderItem->quantity = $item['quantity'];
                $orderItem->price = $item['price'];
                $orderItem->save();
                
                // Update product stock
                $product = Product::find($id);
                if ($product) {
                    $product->stock_quantity -= $item['quantity'];
                    $product->save();
                }
            }
            
            // Clear the cart
            session()->forget('cart');
            
            DB::commit();
            
            // Redirect to order confirmation page
            return redirect()->route('order.confirmation', $order->order_number)
                ->with('success', 'Your order has been placed successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout error: ' . $e->getMessage());
            
            return back()->with('error', 'There was an error processing your order. Please try again.');
        }
    }
    
    /**
     * Show order confirmation page.
     */
    public function orderConfirmation($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        
        // Verify that the order belongs to the current user if logged in
        if (Auth::check() && $order->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('orders.confirmation', compact('order'));
    }
}
