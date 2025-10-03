<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()->with(['items.product'])->latest()->take(5)->get();
        $cartItems = Session::get('cart', []);
        
        $cartTotal = 0;
        foreach ($cartItems as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }
        
        return view('dashboard', [
            'user' => $user,
            'orders' => $orders,
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal
        ]);
    }
}
