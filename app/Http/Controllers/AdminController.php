<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\User;
use App\Models\Foodchef;
use App\Models\Reservation;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Notifications\AdminCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function users(Request $request)
    {
        $type = $request->get('type', 'user');

        $users = User::when($type === 'admin', function ($query) {
            $query->where('usertype', '1');
        }, function ($query) {
            $query->where('usertype', '0');
        })->paginate(10);

        return view('admin.users', compact('users', 'type'));
    }

    public function newAdmin()
    {
        return view('admin.newuser');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $profilePhotoName = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                // create uniqe name for image
                $profilePhotoName = time() . '.' . $image->getClientOriginalExtension();
                // move the image to public/userimage folder
                $image->move(public_path('userimage'), $profilePhotoName); // ← حفظ الصورة في مجلد عام
            } else {
                $profilePhotoName = 'https://ui-avatars.com/api/?name=' . urlencode($request->name) . '&background=random&color=fff';
                // $user->image = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random&color=fff';

            }

            $usertype = '1';
            $password = $request->password;

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'usertype' => $usertype,
                'password' => Hash::make($password),
                'profile_photo_path' => $profilePhotoName,
            ]);

            $user->notify(new AdminCreated($password));

            return redirect()->route('users.list')->with('success', 'Admin created successfully.');

        } catch (\Exception $e) {
            Log::error('Admin creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while creating the admin. ');
        }
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->back()->with('success', 'User Deleted Successfuly');
    }

}


