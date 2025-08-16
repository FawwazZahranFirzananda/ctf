@extends('layouts.master')
@section('title', 'User Statistics Details')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Statistics @endslot
    @slot('title') User Statistics Details @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">User Statistics Information</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>User:</strong>
                                <p class="text-muted">{{ $userStat->users->name ?? 'N/A' }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Score:</strong>
                                <p class="text-muted">{{ $userStat->score }}</p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Rank:</strong>
                                <p class="text-muted">{{ $userStat->rank }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Challenges Solved:</strong>
                                <p class="text-muted">{{ $userStat->challenges_solved }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('user_stats.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection