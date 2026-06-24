<?php

namespace App\Http\Controllers\API;

use App\Models\Food;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Livewire\Attributes\Validate;
use App\Http\Requests\FoodRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $selectedCategory = $request->query('category');

        $query = Food::query();

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        $perPage = ($user && $user->usertype == '1') ? 9 : 6;
        $foods = $query->latest()->paginate($perPage);

        return response()->json([
            'status' => true,
            'message' => 'Food list fetched successfully.',
            'data' => $foods
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FoodRequest $request)
    {
        try {
            $data = $request->except('image');

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move('foodimage', $imagename);
                $data['image'] = $imagename;
            } else {
                $data['image'] = 'https://ui-avatars.com/api/?name=' . urlencode($data['title']) . '&background=random&color=fff';
            }

            $food = Food::Create($data);

            return response()->json([
                'status' => true,
                'message' => 'Food created successfully',
                'data' => $food
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Food $food)
    {
        try {
            $data = $request->validate([
                'title' => ['sometimes', 'required', 'string'],
                'price' => ['sometimes', 'required', 'numeric', 'min:0'],
                'category_id' => ['sometimes', 'required', 'exists:categories,id'],
                'description' => 'nullable|string|max:1000',
                'image' => ['sometimes', 'required', 'image'],
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('foodimage'), $imageName);

                if ($food->image && !Str::startsWith($food->image, 'http')) {
                    @unlink(public_path('foodimage/' . $food->image));
                }

                $data['image'] = $imageName;

            }

            $food->update($data);

            return Response::json([
                'status' => true,
                'message' => 'Fodd Updated Successfully',
                'data' => $food,
            ], 201);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => false,
                'message' => 'Update Failed',
                'data' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $food = Food::findOrFail($id);

            if ($food->image && file_exists(public_path('foodimage/' . $food->image))) {
                unlink(public_path('foodimage/' . $food->image));
            }

            $food->delete();

            return Response::json([
                'status' => true,
                'message' => 'Fodd Deleted Successfully',
                // 'data' => $food,
            ], 201);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => false,
                'message' => 'Delete Failed',
                'data' => $e->getMessage(),
            ], 500);
        }
    }
}
