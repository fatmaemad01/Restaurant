<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Food;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Foodchef;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
// استخدم باقي الموديلات اللي تحتاجها للبحث

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $page = $request->input('page', 'dashboard');

        if (!$query) {
            return redirect()->back()->with('message', 'Please enter a search query.');
        }

        switch ($page) {
            case 'orders':
                $orders = Order::where('name', 'LIKE', "%{$query}%")
                    ->orWhere('phone', 'LIKE', "%{$query}%")
                    ->orWhere('status', 'LIKE', "%{$query}%")
                    ->paginate(10);

                return view('admin.orders', compact('orders'))->with('search', $query);

            case 'users':
                $users = User::where('name', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%")
                    ->paginate(10);

                return view('admin.users', compact('users'))->with('search', $query);

            case 'foods':

                $foods = Food::where('title', 'LIKE', "%{$query}%")
                    ->orWhere('price', 'LIKE', "%{$query}%")
                    ->paginate(9);

                $categories = Category::all(); // إذا تحتاج ترسل الفئات مع البحث

                return view('admin.foodmenu', compact('foods', 'categories'))->with('search', $query);

            case 'chefs':
                $chefs = Foodchef::where('name', 'LIKE', "%{$query}%")
                    ->orWhere('speciality', 'LIKE', "%{$query}%")
                    ->paginate(9);

                return view('admin.foodchef', compact('chefs'))->with('search', $query);

            case 'reservations':
                $reservations = Reservation::where('name', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%")
                    ->orWhere('phone', 'LIKE', "%{$query}%")
                    ->paginate(10);

                return view('admin.reservations', compact('reservations'))->with('search', $query);

            case 'dashboard':
                $queryLower = strtolower($query);
                if (str_contains($queryLower, 'اضافة ادمن') || str_contains($queryLower, 'new admin') || str_contains($queryLower, 'add admin') || str_contains($queryLower, 'admin')) {
                    return redirect()->route('users.create.admin'); 
                }

                if (str_contains($queryLower, 'اضافة طعام') || str_contains($queryLower, 'new food') || str_contains($queryLower, 'add food')) {
                    return redirect()->route('food.create'); 
                }

                if (str_contains($queryLower, 'اضافة شيف') || str_contains($queryLower, 'new chef') || str_contains($queryLower, 'add chef')) {
                    return redirect()->route('chef.create'); 
                }

                if (str_contains($queryLower, 'food') || str_contains($queryLower, 'طعام') || str_contains($queryLower, 'أطعمة')) {
                    return redirect()->route('food.menu');
                }

                if (str_contains($queryLower, 'order') || str_contains($queryLower, 'طلب') || str_contains($queryLower, 'طلبات')) {
                    return redirect()->route('orders.view');
                }

                if (str_contains($queryLower, 'user') || str_contains($queryLower, 'مستخدم')) {
                    return redirect()->route('users.list'); 
                }

                if (str_contains($queryLower, 'شيف') || str_contains($queryLower, 'chef')) {
                    return redirect()->route('chef.view');
                }

                if (str_contains($queryLower, 'حجز') || str_contains($queryLower, 'reservation')) {
                    return redirect()->route('admin.reservation'); 
                }

                if (str_contains($queryLower, 'بروفايل') || str_contains($queryLower, 'profile')) {
                    return redirect()->route('custom.profile'); 
                }

                return redirect()->route('dashboard')->with('error', 'No matching page found.');

            default:

                return redirect()->back()->with('error', 'Invalid search page.');
        }
    }

}
