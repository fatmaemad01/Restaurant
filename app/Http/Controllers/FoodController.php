<?php

namespace App\Http\Controllers;

use Auth;
use App\Models\Cart;
use App\Models\Food;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\FoodRequest;

class FoodController extends Controller
{
    public function foodmenu(Request $request)
    {
        $user = Auth::user();
        $categories = Category::all();
        $selectedCategory = $request->query('category');

        $foodsQuery = Food::query();

        if ($selectedCategory) {
            $foodsQuery->where('category_id', $selectedCategory);
        }

        // if user is Admin
        if ($user && $user->usertype === '1') {
            $foods = $foodsQuery->latest()->paginate(9);
            return view('admin.foodmenu', compact('foods', 'categories'));
        }

        // any another user
        $foods = $foodsQuery->paginate(6);
        $count = Auth::check() ? Cart::where('user_id', $user->id)->count() : 0;

        return view('menu', compact('foods', 'categories', 'selectedCategory', 'count'));
    }

    public function createfood()
    {
        $categories = Category::all();
        return view('admin.newfood', compact('categories'));
    }

    public function storefood(FoodRequest $request)
    {
        try {
            $food = new Food();

            $food->title = $request->title;
            $food->price = $request->price;
            $food->description = $request->description;
            $food->category_id = $request->category_id;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move('foodimage', $imagename);
                $food->image = $imagename;
            } else {
                $food->image = 'https://ui-avatars.com/api/?name=' . urlencode($food->title) . '&background=random&color=fff';
            }

            $food->save();

            return redirect()->back()->with('success', "$food->title added successfully!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Failed to add $food->title. Please try again.");
        }
    }

    public function editfood($id)
    {
        $food = Food::find($id);
        $categories = Category::all();
        $pageTitle = "Update ($food->title) Details ";
        return view('admin.updatefood', compact('food', 'categories', 'pageTitle'));
    }

    public function updatefood(FoodRequest $request, $id)
    {
        try {
            $food = Food::findOrFail($id);

            $food->title = $request->title;
            $food->price = $request->price;
            $food->description = $request->description;
            $food->category_id = $request->category_id;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('foodimage'), $imagename);

                if ($food->image && file_exists(public_path('foodimage/' . $food->image))) {
                    unlink(public_path('foodimage/' . $food->image));
                }

                $food->image = $imagename;
            }

            $food->save();

            return redirect()->route('food.menu')->with('success', "$food->title updated successfully!");
        } catch (\Exception $e) {
            return redirect()->route('food.menu')->with('error', "Failed to update $food->title. Please try again.");
        }
    }

    public function deletefood($id)
    {
        try {
            $food = Food::findOrFail($id);

            if ($food->image && file_exists(public_path('foodimage/' . $food->image))) {
                unlink(public_path('foodimage/' . $food->image));
            }

            $food->delete();

            return redirect()->back()->with('success', "$food->title deleted successfully !");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Failed to delete $food->title .");
        }
    }

}
