@extends('layouts.master')

@section('title') Submission Detail @endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Competition @endslot
        @slot('li_2') Submission @endslot
        @slot('title') Submission Detail @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Submission Detail</h4>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Competition Information</h5>
                            <p><strong>Title:</strong> {{ $competition->title }}</p>
                            <p><strong>Creator:</strong> {{ $competition->user->name ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Participant Information</h5>
                            <p><strong>Total Points:</strong> <span class="text-success fw-bold">{{ $totalPoints }}</span></p>
                            <p><strong>Total Submissions:</strong> {{ $submissions->count() }}</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Challenge</th>
                                    <th>Flag</th>
                                    <th>Status</th>
                                    <th>Submission Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $submission->competitionDetail->title ?? 'N/A' }}</td>
                                    <td>{{ $submission->flag }}</td>
                                    <td>
                                        @if($submission->is_correct)
                                            <span class="badge bg-success">Correct</span>
                                            <span class="ms-1">+{{ $submission->competitionDetail->points ?? 0 }} points</span>
                                        @else
                                            <span class="badge bg-danger">Incorrect</span>
                                        @endif
                                    </td>
                                    <td>{{ $submission->submitted_at->format('d M Y H:i:s') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('competition-submissions.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line align-bottom me-1"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
