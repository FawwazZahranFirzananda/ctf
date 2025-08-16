@extends('layouts.master')
@section('title', 'Challenge Details')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Challenges @endslot
    @slot('title') Challenge Details @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Challenge Information Details</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Challenge Title:</strong>
                                <p class="text-muted">{{ $challenge->title }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Category:</strong>
                                <p class="text-muted">{{ $challenge->category->name ?? '-' }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Creator:</strong>
                                <p class="text-muted">{{ $challenge->user->name ?? '-' }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Points:</strong>
                                <p class="text-muted">{{ $challenge->points }}</p>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Difficulty Level:</strong>
                                <p class="text-muted">
                                    @if($challenge->difficulty == 'easy')
                                        <span class="badge bg-success">Easy</span>
                                    @elseif($challenge->difficulty == 'medium')
                                        <span class="badge bg-warning">Medium</span>
                                    @else
                                        <span class="badge bg-danger">Hard</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <p class="text-muted">
                                    @if($challenge->is_hidden)
                                        <span class="badge bg-secondary">Hidden</span>
                                    @else
                                        <span class="badge bg-primary">Active</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Flag:</strong>
                                <p class="text-muted">{{ $challenge->flag }}</p>
                            </div>

                            <div class="mb-3">
                                <strong>Total Solved:</strong>
                                <p class="text-muted">{{ $challenge->solved_count }}</p>
                            </div>

                            <div class="mb-3">
                                <strong>Total Failed:</strong>
                                <p class="text-muted">{{ $challenge->failed_count }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Description:</strong>
                        <div class="card p-3 bg-light">
                            {!! nl2br(e($challenge->description)) !!}
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('challenges.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line align-bottom me-1"></i> Back
                        </a>

                        {{-- 
                        <div class="d-flex gap-2">
                            <a href="{{ route('challenges.edit', $challenge->id) }}" class="btn btn-warning">
                                <i class="ri-edit-line align-bottom me-1"></i> Edit
                            </a>
                        </div> 
                        --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 1500
        });
    @endif
</script>
@endsection
