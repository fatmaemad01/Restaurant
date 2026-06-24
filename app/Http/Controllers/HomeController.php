<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Cart;
use App\Models\Food;
use App\Models\Order;
use App\Models\Category;
use App\Models\Foodchef;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $count = 0;

        if ($user) {
            $count = Cart::where('user_id', $user->id)->count();
        }
        $foods = Food::all();
        $chefs = Foodchef::all();
        $categories = Category::with('foods')->get();

        return view('home', compact('count', 'categories'))->with('chefs', $chefs)->with('foods', $foods);
    }


    public function redirect()
    {
        $foods = Food::all();
        $chefs = Foodchef::all();

        if (Auth::check()) { // If user is authenticated
            $usertype = Auth::user()->usertype;

            if ($usertype == '1') {
                $today = Carbon::today();

                $todayOrdersCount = Order::whereDate('created_at', $today)->count();

                $todayRevenue = Order::whereDate('created_at', $today)->sum('total_price'); // total = عمود المبلغ الإجمالي

                $todayCustomers = Order::whereDate('created_at', $today)->distinct('user_id')->count('customer_id');

                $latestOrders = Order::with(['user', 'items'])->latest()->take(5)->get();

                return view('admin.dashboard', compact(
                    'chefs',
                    'foods',
                    'todayOrdersCount',
                    'todayRevenue',
                    'todayCustomers',
                    'latestOrders'
                ));

            } else {
                $user_id = Auth::user()->id;
                $count = Cart::where('user_id', $user_id)->count();
                $categories = Category::with('foods')->get();

                return view('home')->with('chefs', $chefs)->with('foods', $foods)->with('count', $count)->with('categories', $categories);
            }
        }

        // If no user is authenticated, just show home page
        return view('home')->with('chefs', $chefs)->with('foods', $foods);
    }

    // public function users()
    // {
    //     return view('admin.users');
    // }

}
