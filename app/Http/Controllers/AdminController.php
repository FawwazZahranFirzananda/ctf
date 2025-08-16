<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class AdminController extends Controller
{
    public function index()
    {
        $admins = User::where('role', 'admin')
                    ->orderBy('name')
                    ->paginate(10);
        
        return view('admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $admin = new User();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        $admin->role = 'admin'; // set default role
        $admin->bio = '-';
    
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $admin->avatar = $avatarPath;
        }
    
        $admin->save();
    
        return redirect()->route('admin.index')->with('success', 'Admin created successfully.');
    }
    

    /**
     * Display the specified user.
     */
    public function show(User $admin)
    {
        return view('admin.show', compact('admin'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $admin)
    {
        return view('admin.edit', compact('admin'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $admin)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$admin->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    
        // Hanya tambahkan validasi password jika password diisi
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Rules\Password::defaults()];
        }
    
        $request->validate($rules);
    
        $admin->name = $request->name;
        $admin->email = $request->email;
    
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }
    
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if ($admin->avatar && Storage::exists('public/'.$admin->avatar)) {
                Storage::delete('public/'.$admin->avatar);
            }
    
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $admin->avatar = $avatarPath;
        }
    
        $admin->save();
    
        return redirect()->route('admin.index')->with('success', 'Admin updated successfully.');
    }
    

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $admin)
    {
        // Delete avatar if exists
        if ($admin->avatar && Storage::exists('public/'.$admin->avatar)) {
            Storage::delete('public/'.$admin->avatar);
        }

        $admin->delete();

        return redirect()->route('admin.index')->with('success', 'Admin deleted successfully.');
    }
}
