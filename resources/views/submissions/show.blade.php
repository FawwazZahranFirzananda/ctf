@extends('layouts.master')
@section('title', 'Detail Submission')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Submission @endslot
    @slot('title') Detail Submission @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Detail Informasi Submission</h4>
                    
                    <div class="mb-3">
                        <strong>Pengguna:</strong>
                        <p class="text-muted">{{ $submission->users->name }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Challenge:</strong>
                        <p class="text-muted">{{ $submission->challenges->title }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Flag yang Dikirim:</strong>
                        <p class="text-muted">{{ $submission->flag }}</p>
                    </div>
                    

                    
                    <div class="mb-3">
                        <strong>Waktu Submit:</strong>
                        <p class="text-muted">
                            @if($submission->submitted_at)
                                {{ \Carbon\Carbon::parse($submission->submitted_at)->translatedFormat('d F Y H:i') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('submissions.index') }}" class="btn btn-secondary">Kembali</a>
                        {{-- <a href="{{ route('submissions.edit', $submission->id) }}" class="btn btn-warning">Edit</a> --}}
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