<?php

namespace App\Http\Controllers;

use App\Models\UserStats;
use Illuminate\Http\Request;

class UserStatsController extends Controller
{
    public function index()
    {        
        $userStats = UserStats::with('users')
            ->orderBy('id', 'desc')
            ->paginate(10);
        return view('user_stats.index', compact('userStats'));
    }

    public function show($id)
    {
        $userStat = UserStats::with('users')->findOrFail($id);
        return view('user_stats.show', compact('userStat'));
    }

    public function destroy($id)
    {
        $userStat = UserStats::findOrFail($id);
        $userStat->delete();
        return redirect()->route('user_stats.index')->with('success', 'User stat deleted successfully.');
    }
}