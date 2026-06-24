<?php

namespace App\Http\Controllers;

use App\Models\Foodchef;
use Illuminate\Http\Request;
use App\Http\Requests\ChefRequest;

class ChefController extends Controller
{
    public function view()
    {
        $chefs = Foodchef::paginate(9);
        return view('admin.foodchef', compact('chefs'));
    }


    public function create()
    {
        return view('admin.addchef');
    }

    public function store(ChefRequest $request)
    {
        $image = $request->file('image');
        $imagename = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('chefimage'), $imagename);

        $chef = Foodchef::create($request->except('image'));
        $chef->image = $imagename;
        $chef->save();

        return redirect()->route('chef.view')->with('success', "$chef->name added Successfully.");
    }

    public function edit($id)
    {
        $chef = Foodchef::find($id);
        $pageTitle = 'Update # ' . $chef->id . ' Chef Details';
        return view('admin.updateChef', compact('chef', 'pageTitle'));
    }


    public function update(ChefRequest $request, $id)
    {
        $chef = Foodchef::findOrFail($id);

        $chef->name = $request->name;
        $chef->speciality = $request->speciality;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('chefimage'), $imagename);

            if ($chef->image && file_exists(public_path('chefimage/' . $chef->image))) {
                unlink(public_path('chefimage/' . $chef->image));
            }

            $chef->image = $imagename;
        }

        $chef->save();

        return redirect()->route('chef.view')->with('success', "$chef->name Updated.");
    }
    
    public function destroy($id)
    {
        $chef = Foodchef::find($id);
        if ($chef->image && file_exists(public_path('chefimage/' . $chef->image))) {
            unlink(public_path('chefimage/' . $chef->image));
        }

        $chef->delete();

        return redirect()->back()->with('success', "$chef->name Deleted !");
    }
}

