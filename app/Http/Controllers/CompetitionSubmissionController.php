<?php

namespace App\Http\Controllers;

use App\Models\Competitions;
use App\Models\CompetitionSubmissions;
use Illuminate\Http\Request;

class CompetitionSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get unique user-competition pairs with their submissions count
        $submissions = CompetitionSubmissions::selectRaw('
                user_id,
                competition_id,
                COUNT(*) as submissions_count,
                MAX(submitted_at) as last_submission
            ')
            ->with(['competition:id,title', 'user:id,name'])
            ->groupBy('user_id', 'competition_id')
            ->orderBy('last_submission', 'desc')
            ->paginate(10);
    
        // Calculate total points for each user in each competition
        $submissions->getCollection()->transform(function ($item) {
            $item->total_points = CompetitionSubmissions::where('user_id', $item->user_id)
                ->where('competition_id', $item->competition_id)
                ->where('is_correct', 1)
                ->with(['competitionDetail:id,points'])
                ->get()
                ->sum(function($submission) {
                    return $submission->competitionDetail->points ?? 0;
                });
    
            // Load the competition and user relationships
            $item->load(['competition:id,title', 'user:id,name']);
            
            return $item;
        });
    
        return view('competition-submission.index', compact('submissions'));
    }

    public function show($userId, $competitionId)
    {
        // Get the competition details
        $competition = Competitions::with('user')->findOrFail($competitionId);
        
        // Get all submissions for this user and competition
        $submissions = CompetitionSubmissions::with(['competitionDetail', 'user'])
            ->where('user_id', $userId)
            ->where('competition_id', $competitionId)
            ->orderBy('submitted_at', 'desc')
            ->get();
            
        // Calculate total points
        $totalPoints = $submissions->where('is_correct', 1)
            ->sum(function($submission) {
                return $submission->competitionDetail->points ?? 0;
            });
            
        return view('competition-submission.show', compact('competition', 'submissions', 'totalPoints'));
    }

    // Add this to your CompetitionSubmissionController

    public function destroy($id)
    {
        try {
            // Find the submission
            $submission = CompetitionSubmissions::findOrFail($id);
            
            // Store competition and user ID for redirect
            $competitionId = $submission->competition_id;
            $userId = $submission->user_id;
            
            // Delete the submission
            $submission->delete();
            
            return redirect()
                ->route('competition-submissions.index')
                ->with('success', 'Submission deleted successfully.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete submission: ' . $e->getMessage());
        }
    }




    
}