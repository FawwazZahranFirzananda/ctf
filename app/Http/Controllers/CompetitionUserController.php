<?php

namespace App\Http\Controllers;

use App\Models\Competitions;
use Illuminate\Http\Request;
use App\Models\CompetitionDetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\CompetitionSubmissions;

class CompetitionUserController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
    
        $competitions = Competitions::where('is_active', 1)
            ->where('end_time', '>', now())
            ->get()
            ->map(function ($competition) use ($userId) {
                $competition->has_joined = CompetitionSubmissions::where('competition_id', $competition->id)
                    ->where('user_id', $userId)
                    ->exists();
                return $competition;
            });
    
        return view('competition-user.competition', compact('competitions'));
    }
    
    public function detail($id, $questionId = null)
    {
        $competition = Competitions::with(['details' => function($query) {
            $query->orderBy('order', 'asc');
        }])->findOrFail($id);
    
        $questions = $competition->details;
        
        // Get current question (default to first if not specified)
        $currentQuestion = $questionId 
            ? $questions->firstWhere('id', $questionId)
            : $questions->first();
    
        // Get user's submissions for the current question
        $submissions = CompetitionSubmissions::where('competition_id', $id)
            ->where('competition_detail_id', $currentQuestion->id ?? null)
            ->where('user_id', Auth::id())
            ->orderBy('submitted_at', 'desc')
            ->get();
    
        // Get all questions user has answered in this competition
        $userAnsweredQuestions = CompetitionSubmissions::where('competition_id', $id)
            ->where('user_id', Auth::id())
            ->get();
    
        // Get only the first correct submission for each question
        $correctSubmissions = $userAnsweredQuestions
            ->where('is_correct', true)
            ->groupBy('competition_detail_id')
            ->map(function ($submissions) {
                return $submissions->first();
            });
    
        $answeredQuestionIds = $userAnsweredQuestions->pluck('competition_detail_id')->unique();
    
        // Calculate user's total score using only first correct submissions
        $userScore = $correctSubmissions->sum(function($sub) {
            return $sub->competitionDetail->points;
        });
    
        // Check if all questions are answered correctly
        $allAnswered = $questions->count() === $correctSubmissions->count();
    
        // Check if current question is the last one
        $isLastQuestion = $currentQuestion && $currentQuestion->id === $questions->last()->id;
    
        return view('competition-user.detail-competition', compact(
            'competition',
            'questions',
            'currentQuestion',
            'submissions',
            'userAnsweredQuestions',
            'userScore',
            'allAnswered',
            'isLastQuestion',
            'answeredQuestionIds',
            'correctSubmissions'
        ));
    }
    
    public function submitAnswer(Request $request)
    {
        $request->validate([
            'competition_id' => 'required|exists:m_competitions,id',
            'question_id' => 'required|exists:t_competition_details,id',
            'flag' => 'required|string',
        ]);
    
        $competition = Competitions::findOrFail($request->competition_id);
        $question = CompetitionDetails::findOrFail($request->question_id);
    
        // Check if competition is still active
        if (!$competition->is_active || now() > $competition->end_time) {
            return redirect()->back()->with('error', 'This competition has ended.');
        }
    
        // Check if user already has a correct submission for this question
        $hasCorrectSubmission = CompetitionSubmissions::where('competition_id', $competition->id)
            ->where('competition_detail_id', $question->id)
            ->where('user_id', Auth::id())
            ->where('is_correct', true)
            ->exists();
    
        if ($hasCorrectSubmission) {
            return redirect()->back()->with('info', 'You already answered this question correctly.');
        }
    
        // Check if answer is correct
        $isCorrect = $question->flag === $request->flag;
    
        // Record submission
        CompetitionSubmissions::create([
            'competition_id' => $competition->id,
            'competition_detail_id' => $question->id,
            'user_id' => Auth::id(),
            'flag' => $request->flag,
            'submitted_at' => now(),
            'is_correct' => $isCorrect,
        ]);
    
        return redirect()->back()->with(
            $isCorrect ? 'success' : '',
            $isCorrect ? 'Correct answer! Points awarded.' : 'Incorrect answer. Please try again.'
        );
    }

    

}