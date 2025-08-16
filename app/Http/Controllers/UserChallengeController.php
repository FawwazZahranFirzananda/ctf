<?php

namespace App\Http\Controllers;

// All necessary models and facades are included
use App\Models\UserStats;
use App\Models\Challenges;
use App\Models\Submissions;
use App\Models\Categories; // Added for clarity
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserChallengeController extends Controller
{
    /**
     * Display a listing of challenges for the user based on skill level and randomization.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        // Assume user model has a 'skill_level' attribute: 'beginner', 'intermediate', or 'advanced'
        // KODE BARU: Menentukan level keahlian secara dinamis berdasarkan skor
        $score = $user->userStats->score ?? 0; // Ambil skor user, default 0 jika belum ada

        if ($score >= 1000) { // Contoh: Skor di atas 1500 dianggap Advanced
            $userSkillLevel = 'advanced';
        } elseif ($score >= 200) { // Contoh: Skor di atas 500 dianggap Intermediate
            $userSkillLevel = 'intermediate';
        } else { // Sisanya adalah Beginner
            $userSkillLevel = 'beginner';
        }

        // 1. Get IDs of all challenges the user has solved correctly
        $solvedChallengeIds = $user->submissions()
            ->where('is_correct', 1)
            ->pluck('challenge_id')
            ->unique();

        // 2. Build the base query for challenges accessible by the user's skill level
        $accessibleChallengesQuery = Challenges::where('is_hidden', 0);

        switch ($userSkillLevel) {
            case 'intermediate':
                $accessibleChallengesQuery->whereIn('difficulty', ['easy', 'medium']);
                break;
            case 'advanced':
                // 'advanced' can see all, so no difficulty filter is needed
                break;
            default: // for 'beginner' and any other cases
                $accessibleChallengesQuery->where('difficulty', 'easy');
                break;
        }

        // 3. Count accessible but UNSOLVED challenges to determine sample size
        $accessibleUnsolvedCount = (clone $accessibleChallengesQuery)
            ->whereNotIn('id', $solvedChallengeIds)
            ->count();

        // 4. Calculate 75% of the unsolved count for the random sample size
        $randomSampleSize = floor($accessibleUnsolvedCount * 0.75);

        // 5. Get all solved challenges (these must always be shown)
        $solvedChallenges = Challenges::with('category')->whereIn('id', $solvedChallengeIds)->get();

        // 6. Get a random sample of accessible but UNSOLVED challenges using the dynamic size
        $randomUnsolvedChallenges = (clone $accessibleChallengesQuery)
            ->with('category')
            ->whereNotIn('id', $solvedChallengeIds)
            ->inRandomOrder()
            ->take($randomSampleSize)
            ->get();

        // 7. Merge the two collections. Solved are first, then the random unsolved.
        $challenges = $solvedChallenges->merge($randomUnsolvedChallenges)->unique('id');

        // 8. Apply filters from the request (dropdowns) on the final collection
        if ($request->filled('category') && $request->category !== 'all') {
            $challenges = $challenges->where('category_id', $request->category);
        }
        if ($request->filled('difficulty') && $request->difficulty !== 'all') {
            $challenges = $challenges->where('difficulty', $request->difficulty);
        }
        if ($request->filled('solved') && $request->solved !== 'all') {
            if ($request->solved === 'solved') {
                $challenges = $challenges->whereIn('id', $solvedChallengeIds);
            } else { // 'unsolved'
                $challenges = $challenges->whereNotIn('id', $solvedChallengeIds);
            }
        }

        // Get categories for the filter dropdown
        $categories = Categories::all();

        // Return the view with the challenges and other necessary data
        return view('challenge-user.index', [
            'challenges' => $challenges,
            'categories' => $categories,
            'userSkillLevel' => $userSkillLevel
        ]);
    }

    // ===================================================================
    // ALL OTHER METHODS ARE PRESERVED BELOW
    // ===================================================================

    public function editProfile()
    {
        $user = Auth::user();
        return view('profile.edit-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'bio' => 'nullable|string|max:500',
        ]);

        $user->name = $request->name;
        $user->bio = $request->bio;

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        $user->save();
        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function download($file)
    {
        try {
            $fileName = basename($file);
            $filePath = storage_path('app/public/file_challenges/' . $fileName);

            if (!file_exists($filePath)) {
                abort(404, 'File not found');
            }

            $challenge = Challenges::where('file_url', 'like', '%'.$fileName)->first();
            $downloadName = $challenge->file_original_name ?? $fileName;

            return response()->download($filePath, $downloadName);

        } catch (\Exception $e) {
            abort(500, 'Failed to download file: '.$e->getMessage());
        }
    }

    public function submitFlag(Request $request)
    {
        $request->validate([
            'challenge_id' => 'required|exists:m_challenges,id',
            'flag' => 'required|string|max:255'
        ]);

        $user = Auth::user();
        $challenge = Challenges::findOrFail($request->challenge_id);
        $submittedFlag = trim(strip_tags($request->flag));

        if (Submissions::where('user_id', $user->id)
            ->where('challenge_id', $challenge->id)
            ->where('is_correct', 1)
            ->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You have already solved this challenge!'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $isCorrect = hash_equals($challenge->flag, $submittedFlag);

            Submissions::create([
                'user_id' => $user->id,
                'challenge_id' => $challenge->id,
                'flag' => $submittedFlag,
                'submitted_at' => now(),
                'is_correct' => $isCorrect ? 1 : 2,
            ]);

            if ($isCorrect) {
                $this->handleCorrectSubmission($user, $challenge);
            } else {
                $this->handleFailedSubmission($challenge);
            }

            DB::commit();

            return response()->json([
                'success' => $isCorrect,
                'message' => $isCorrect
                    ? 'Correct flag! Challenge solved!'
                    : 'Wrong flag! Try again.'
            ], $isCorrect ? 200 : 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Flag submission error", [
                'user_id' => $user->id,
                'challenge_id' => $challenge->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your submission.'
            ], 500);
        }
    }

    protected function handleCorrectSubmission($user, $challenge)
    {
        $uniqueSolversCount = Submissions::where('challenge_id', $challenge->id)
            ->where('is_correct', 1)
            ->distinct('user_id')
            ->count('user_id');

        $challenge->update(['solved_count' => $uniqueSolversCount]);

        $userStats = UserStats::firstOrCreate(
            ['user_id' => $user->id],
            ['score' => 0, 'rank' => 0, 'challenges_solved' => 0]
        );

        $userStats->increment('challenges_solved');
        $userStats->increment('score', $challenge->points);
        $this->updateUserRanks();
    }

    protected function handleFailedSubmission($challenge)
    {
        try {
            $affected = DB::table('m_challenges')
                ->where('id', $challenge->id)
                ->update([
                    'failed_count' => DB::raw('COALESCE(failed_count, 0) + 1')
                ]);

            if ($affected === 0) {
                throw new \RuntimeException("No rows affected when updating failed_count");
            }

            Log::debug('Failed count updated', [
                'challenge_id' => $challenge->id,
                'new_count' => $challenge->fresh()->failed_count
            ]);

        } catch (\Exception $e) {
            Log::error("Failed count update failed", [
                'challenge_id' => $challenge->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    protected function updateUserRanks()
    {
        $users = UserStats::orderBy('score', 'desc')->get();

        $rank = 1;
        $previousScore = null;
        $skip = 0;

        foreach ($users as $index => $userStat) {
            if ($previousScore !== null && $userStat->score < $previousScore) {
                $rank = $index + 1;
            }

            $userStat->rank = $rank;
            $userStat->save();

            $previousScore = $userStat->score;
        }
    }
}
