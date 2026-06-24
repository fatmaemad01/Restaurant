<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    
    public function store(CartRequest $request , $id)
    {
        if (Auth::id())
        {
            $user_id = Auth::id();
            $food_id = $id;
            $quantity = $request->quantity;

            $cart = New Cart;

            $cart->user_id = $user_id;
            $cart->food_id = $food_id;
            $cart->quantity = $quantity;

            $cart->save();
            
            return redirect()->back()->with('success', 'Items Added to Cart.');
        }
        else{
            return redirect()->route('login');
        }
    }

    public function view()
    {
        $count = Cart::where('user_id', Auth::id())->count();
        $cart_data = Cart::with('food')->get();

        return view('showCart')->with('count' , $count)->with('cart_data', $cart_data);
    }

    public function delete($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();

        return redirect()->back()->with('success' ,'Deleted Success.');
    }
}
