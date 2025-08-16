<?php

namespace App\Http\Controllers;

use App\Models\Submissions;
use App\Models\Challenges;
use App\Models\User;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    // List all submissions with pagination
    public function index()
    {
        $submissions = Submissions::with(['users', 'challenges'])
                        ->orderBy('submitted_at', 'desc')
                        ->paginate(10);
        
        return view('submissions.index', compact('submissions'));
    }


    // Show single submission
    public function show($id)
    {
        $submission = Submissions::with(['users', 'challenges'])
                      ->findOrFail($id);
        
        return view('submissions.show', compact('submission'));
    }

    // Delete submission
    public function destroy($id)
    {
        $submission = Submissions::findOrFail($id);
        $challenge = $submission->challenges;
        
        // Update the challenge counts based on the submission being deleted
        if ($submission->is_correct === 1) {
            $challenge->decrement('solved_count');
        } else {
            $challenge->decrement('failed_count');
        }
        
        $submission->delete();
        
        return redirect()->route('submissions.index')->with('success', 'Submission deleted successfully.');
    }
}