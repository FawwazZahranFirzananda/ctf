@extends('layouts.layouts-horizontal')

@section('title') Competition Detail @endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Competition @endslot
        @slot('title') {{ $competition->title }} @endslot
    @endcomponent

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">{{ $competition->title }}</h4>
                        
                        <div class="mb-4">
                            <p>{{ $competition->description }}</p>
                            <div class="d-flex justify-content-between text-muted">
                                <small>
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($competition->start_time)->format('M d, Y H:i') }} - 
                                    {{ \Carbon\Carbon::parse($competition->end_time)->format('M d, Y H:i') }}
                                </small>
                            </div>
                            <div class="mb-4">
                                <div class="progress mt-4">
                                    @php
                                        $totalQuestions = $questions->count();
                                        // Count distinct questions that have been answered (at least once)
                                        $answeredQuestions = $answeredQuestionIds->count();
                                        $percentage = $totalQuestions > 0 ? ($answeredQuestions / $totalQuestions) * 100 : 0;
                                        $percentage = min($percentage, 100); // Ensure it doesn't exceed 100%
                                        $allAnswered = $answeredQuestions == $totalQuestions;
                                    @endphp
                                    <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%" 
                                         aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ round($percentage) }}%
                                    </div>
                                </div>
                                <p class="text-center mt-2">
                                    {{ $answeredQuestions }} of {{ $totalQuestions }} questions attempted
                                </p>
                            </div>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- Current Question -->
                        @if($currentQuestion)
                        @php
                            $questionIndex = $questions->search(function ($q) use ($currentQuestion) {
                                return $q->id === $currentQuestion->id;
                            }) + 1;
                        @endphp
                            <div class="question-container">
                                <h5>Question {{ $questionIndex }}: {{ $currentQuestion->title }}</h5>
                                <p class="mb-3">{{ $currentQuestion->description }}</p>
                                
                                @if($currentQuestion->file_url)
                                    <div class="mb-3">
                                        <a href="{{ asset('storage/' . $currentQuestion->file_url) }}" target="_blank" class="btn btn-outline-primary">
                                            <i class="fas fa-download me-1"></i> Download Attachment
                                        </a>
                                    </div>
                                @endif
                                
                                <p class="text-muted">Points: {{ $currentQuestion->points }}</p>
                                
                                <!-- Submission Form -->
                                <form action="{{ route('competition-user.submit-answer') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="competition_id" value="{{ $competition->id }}">
                                    <input type="hidden" name="question_id" value="{{ $currentQuestion->id }}">
                                    
                                    <div class="mb-3">
                                        <label for="flag" class="form-label">Your Answer (Flag)</label>
                                        <input type="text" class="form-control" id="flag" name="flag" required>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <!-- Back Button -->
                                        @if($currentQuestion->id !== $questions->first()->id)
                                            <a href="{{ route('competition-user.detail', ['id' => $competition->id, 'question' => $questions->where('order', '<', $currentQuestion->order)->last()->id]) }}" 
                                               class="btn btn-outline-secondary">
                                                <i class="fas fa-backward me-1"></i> Back
                                            </a>
                                        @else
                                            <div></div> <!-- Empty div to maintain space -->
                                        @endif
                                        
                                        <!-- Submit Button -->
                                        <button type="submit" class="btn btn-primary">
                                            Submit Answer
                                        </button>
                                        
                                        <!-- Continue Button (only show if not last question) -->
                                        @if($currentQuestion->id !== $questions->last()->id)
                                            <a href="{{ route('competition-user.detail', ['id' => $competition->id, 'question' => $questions->where('order', '>', $currentQuestion->order)->first()->id]) }}" 
                                               class="btn btn-outline-primary">
                                                Continue <i class="fas fa-forward ms-1"></i>
                                            </a>
                                        @else
                                            <div></div> <!-- Empty div to maintain space -->
                                        @endif
                                    </div>
                                </form>
                                
                                <!-- Previous Submissions -->
                            </div>
                        @else
                            <div class="alert alert-info">
                                Please select a question from the navigation above.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Competition Status Sidebar -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Competition Status</h4>
                        
                        
                        <h5 class="mb-3">Your Progress</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Question</th>
                                        <th>Status</th>
                                        <th>Points</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($questions as $question)
                                    @php
                                        $isCorrect = $correctSubmissions->has($question->id);
                                        $isAnswered = $answeredQuestionIds->contains($question->id);
                                    @endphp
                                    <tr>
                                        <td>Question {{ $loop->iteration }}</td>
                                        <td>
                                            @if($isCorrect)
                                                <span class="badge bg-success">Correct</span>
                                            @elseif($isAnswered)
                                                <span class="badge bg-warning">Answered</span>
                                            @else
                                                <span class="badge bg-secondary">Not Attempted</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $isCorrect ? $question->points : 0 }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                
                                <tfoot>
                                    <tr>
                                        <th>Total</th>
                                        <th></th>
                                        <th>{{ $userScore }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        
                        <!-- Check Result Button - Shown when all questions are answered -->
                        @if($allAnswered)
                            <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#resultModal">
                                <i class="fas fa-trophy me-2"></i> Check Final Result
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Completion Modal - Shown when all questions are answered -->
<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="resultModalLabel">Competition Completed!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <!-- Avatar dihapus -->
                    <h3 class="text-success">Congratulations!</h3>
                    <p>You've completed all questions in this competition!</p>
                </div>

                <div class="card border-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title text-center">Final Score Summary</h5>
                        <div class="row text-center">
                            <div class="col-md-6 mb-3">
                                <h2 class="text-success">{{ $answeredQuestions }}/{{ $totalQuestions }}</h2>
                                <p class="text-muted mb-0">Questions Answered</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h2 class="text-success">{{ $userScore }} pts</h2>
                                <p class="text-muted mb-0">Total Points</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('competition-user.index') }}" class="btn btn-success">
                    <i class="fas fa-home me-1"></i> Back to Competitions
                </a>
            </div>
        </div>
    </div>
</div>


@if($allAnswered && $isLastQuestion)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Automatically show modal when completing last question
                var resultModal = new bootstrap.Modal(document.getElementById('resultModal'));
                resultModal.show();
                
                // Celebration effect
                confetti({
                    particleCount: 150,
                    spread: 100,
                    origin: { y: 0.6 }
                });
            });
        </script>
    @endpush
@endif
@endsection

@section('script')
<script src="{{ URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/dashboard-analytics.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection