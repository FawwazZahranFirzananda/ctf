<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserStats;
use App\Models\Submissions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;
use App\Models\CompetitionSubmissions;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::where('role', 'user')
            ->leftJoin('t_user_stats', 'users.id', '=', 't_user_stats.user_id')
            ->select('users.*', 't_user_stats.score', 't_user_stats.rank') // Tambahkan rank di sini
            ->orderBy('t_user_stats.score', 'desc')
            ->orderBy('name')
            ->paginate(10);
        
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('users.create');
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
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'bio' => 'nullable|string|max:500',
        ]);
    
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'user'; // set default role
        $user->bio = $request->bio;
    
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }
    
        $user->save();
    
        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }
    

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load('userStats'); // Eager load the userStats relationship
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bio' => 'nullable|string|max:500',
        ]);
    
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = 'user'; // Set default role
        $user->bio = $request->bio;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        
    
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
    
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
                Storage::delete('public/' . $user->avatar);
            }
    
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }
    
        $user->save();
    
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }
    

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {

                // Hapus semua submission dari tabel submissions milik user
                Submissions::where('user_id', $user->id)->delete();
    
                // Hapus semua submission dari tabel competition_submissions milik user
                CompetitionSubmissions::where('user_id', $user->id)->delete();
            
                // Hapus data user stats
                UserStats::where('user_id', $user->id)->delete();
            
        // Delete avatar if exists
        if ($user->avatar && Storage::exists('public/'.$user->avatar)) {
            Storage::delete('public/'.$user->avatar);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}