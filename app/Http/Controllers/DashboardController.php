<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Learning;
use App\Models\UserStats;
use App\Models\Categories;
use App\Models\Challenges;
use App\Models\Submissions;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the appropriate dashboard based on user role
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return $this->adminDashboard();
        } else {
            return $this->userDashboard();
        }
    }

    /**
     * Display the admin dashboard overview
     *
     * @return \Illuminate\View\View
     */
    protected function adminDashboard()
    {
        // Get basic statistics - hanya hitung user dengan role 'user'
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'active_users' => UserStats::whereHas('users', function($query) {
                $query->where('role', 'user');
            })->count(),
            'challenges' => Challenges::count(),
            'categories' => Categories::count(),
            'submissions' => Submissions::count(),
            'announcements' => Announcement::count(),
        ];

        // Get recent activities - hanya ambil user dengan role 'user'
        $recentActivities = [
            'users' => User::where('role', 'user')->latest()->take(5)->get(),
            'challenges' => Challenges::with('category')->latest()->take(5)->get(),
            'submissions' => Submissions::with(['users', 'challenges'])
                ->whereHas('users', function($query) {
                    $query->where('role', 'user');
                })
                ->latest()
                ->take(5)
                ->get(),
        ];

        // Get leaderboard data - hanya user dengan role 'user'
        $leaderboard = UserStats::with(['users' => function($query) {
                $query->where('role', 'user');
            }])
            ->orderByDesc('score')
            ->take(10)
            ->get();

        // Add data for charts
        $chartData = [
            'userRegistrations' => $this->getUserRegistrationData(),
            'submissionTrends' => $this->getSubmissionTrends(),
            'challengeDistribution' => $this->getChallengeDistribution(),
        ];

        return view('dashboard.admin', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'leaderboard' => $leaderboard,
            'chartData' => $chartData,
        ]);
    }

    protected function getUserRegistrationData()
    {
        return User::where('role', 'user')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date');
    }

    protected function getSubmissionTrends()
    {
        return Submissions::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date');
    }

    protected function getChallengeDistribution()
    {
        return Challenges::with('category')
            ->get()
            ->groupBy('category.category_name')
            ->map->count();
    }


    /**
     * Display the user dashboard
     *
     * @return \Illuminate\View\View
     */
    protected function userDashboard()
    {
        $user = Auth::user();

        // 1. Total Score
        $totalScore = UserStats::where('user_id', $user->id)
            ->value('score') ?? 0;

        // 2. Determine category based on score
        $category = 'Beginner';
        if ($totalScore >= 1000) {
            $category = 'Advanced';
        } elseif ($totalScore >= 200) {
            $category = 'Intermediate';
        }

        // 3. Completed Challenges Count
        $completedChallenges = Submissions::where('user_id', $user->id)
            ->where('is_correct', true)
            ->distinct('challenge_id')
            ->count('challenge_id');

        // 4. Recent Activity (Last 5 submissions)
        $recentActivity = Submissions::with('challenges')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 5. Announcements (Pinned first, then recent)
        $announcements = Announcement::orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->with('user')
            ->get();


        $rankUser = UserStats::where('user_id', $user->id)->value('rank') ?? 0;

        return view('dashboard.user', compact(
            'totalScore',
            'completedChallenges',
            'recentActivity',
            'announcements',
            'user',
            'rankUser',
            'category',
        ));
    }


    public function showLearningMaterials()
    {
        try {
            $learningMaterials = Learning::select(['id', 'name', 'overview', 'file_url', 'created_at'])
                ->where('is_active', 1)
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            Log::info('Learning materials retrieved successfully', [
                'count' => $learningMaterials->count(),
                'user_id' => Auth::id()
            ]);

            return view('learning-user.learning', [
                'learningMaterials' => $learningMaterials,
                'user' => Auth::user()
            ]);

        } catch (\Exception $e) {
            Log::error('Error retrieving learning materials', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            // Anda bisa redirect dengan error message
            return back()->with('error', 'Failed to load learning materials');
        }
    }

    public function showLearningDetail($id)
{
    try {
        $learningMaterial = Learning::with('learningDetails')
            ->where('is_active', 1)
            ->findOrFail($id);

        Log::info('Learning material detail retrieved successfully', [
            'learning_id' => $id,
            'user_id' => Auth::id()
        ]);

        return view('learning-user.detail-learning', [
            'learningMaterial' => $learningMaterial,
            'learningDetails' => $learningMaterial->learningDetails,
            'user' => Auth::user()
        ]);

    } catch (\Exception $e) {
        Log::error('Error retrieving learning material detail', [
            'error' => $e->getMessage(),
            'learning_id' => $id,
            'user_id' => Auth::id()
        ]);

        return back()->with('error', 'Learning material not found');
    }
}


public function showLeaderboard()
{
    try {
        // Data untuk leaderboard table
        $leaderboard = UserStats::with(['users' => function($query) {
                $query->where('role', 'user');
            }])
            ->orderByDesc('score')
            ->paginate(10);

        // Tambahkan kategori untuk setiap user di leaderboard
        $leaderboard->getCollection()->transform(function($stats) {
            $stats->category = $this->determineCategory($stats->score);
            return $stats;
        });

        // Data untuk grafik top 10 users
        $topUsers = UserStats::with('users')
            ->orderByDesc('score')
            ->limit(10)
            ->get()
            ->each(function($stats) {
                $stats->category = $this->determineCategory($stats->score);
            });

        // Data untuk score distribution
        $scoreDistribution = UserStats::selectRaw('FLOOR(score/100)*100 as score_range, COUNT(*) as count')
            ->groupBy('score_range')
            ->orderBy('score_range')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->score_range . '-' . ($item->score_range + 99) => $item->count];
            });

        // Current user data
        $currentUser = Auth::user();
        $currentUserStats = null;
        $currentUserPosition = null;

        if ($currentUser) {
            $currentUserStats = UserStats::where('user_id', $currentUser->id)->first();

            if ($currentUserStats) {
                $currentUserStats->category = $this->determineCategory($currentUserStats->score);
                $currentUserPosition = UserStats::where('score', '>', $currentUserStats->score)
                    ->count() + 1;
            }
        }

        return view('leaderboard-user.leaderboard', [
            'leaderboard' => $leaderboard,
            'topUsers' => $topUsers,
            'scoreDistribution' => $scoreDistribution,
            'currentUserStats' => $currentUserStats,
            'currentUserPosition' => $currentUserPosition,
            'currentUser' => $currentUser
        ]);

    } catch (\Exception $e) {
        Log::error('Error retrieving leaderboard', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return back()->with('error', 'Failed to load leaderboard');
    }
}

// Fungsi helper untuk menentukan kategori
private function determineCategory($score)
{
    $score = $score ?? 0;
    if ($score >= 1000) {
        return 'Advanced';
    } elseif ($score >= 200) {
        return 'Intermediate';
    }
    return 'Beginner';
}
}
