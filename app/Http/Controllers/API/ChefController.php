<?php

namespace App\Http\Controllers\API;

use App\Models\Foodchef;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\ChefRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;

class ChefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chefs = Foodchef::all();

        return $chefs;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChefRequest $request)
    {
        try {
            $data = $request->except('image');

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagename = time() . '.' . $image->getClientOriginalExtension();
                $image->move('chefimage', $imagename);
                $data['image'] = $imagename;
            } else {
                $data['image'] = 'https://ui-avatars.com/api/?name=' . urlencode($data['name']) . '&background=random&color=fff';
            }

            $chef = Foodchef::create($data);

            return Response::json([
                'status' => true,
                'message' => 'Chef Created Successfully',
                'data' => $chef
            ], 201);

        } catch (\Throwable $e) {
            return Response::json([
                'status' => false,
                'message' => 'Create Chef Failed',
                'data' => $e->getMessage()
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
    public function update(Request $request, Foodchef $foodchef)
    {
        try {

            $data = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'speciality' => 'nullable|string|max:255',
                'image' => ['sometimes', 'required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120']
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('chefimage'), $imageName);

                if ($foodchef->image && !Str::startsWith($foodchef->image, 'http')) {
                    @unlink(public_path('chefimage/' . $foodchef->image));
                }

                $data['image'] = $imageName;
            }

            $foodchef->update($data);

            // return $foodchef;
            return Response::json([
                'status' => true,
                'message' => 'Chef Updated Successfully',
                'data' => $foodchef,
            ], 201);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update chef',
                'data' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         try {
            $chef = Foodchef::findOrFail($id);

            if ($chef->image && file_exists(public_path('chefimage/' . $chef->image))) {
                unlink(public_path('chefimage/' . $chef->image));
            }

            $chef->delete();

            return Response::json([
                'status' => true,
                'message' => 'Chef Deleted Successfully',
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
