@extends('layouts.master')
@section('title', 'Detail Admin')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Admin @endslot
    @slot('title') Detail Admin @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Detail Informasi Admin</h4>
                    
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            @if($admin->avatar)
                                <img src="{{ asset('storage/' . $admin->avatar) }}" alt="{{ $admin->name }}" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="avatar-xxl bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                    <span class="display-4 text-primary">{{ substr($admin->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Nama Lengkap:</strong>
                                    <p class="text-muted">{{ $admin->name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Email:</strong>
                                    <p class="text-muted">{{ $admin->email }}</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Role:</strong>
                                    <p>
                                        <span class="badge bg-success">
                                            {{ ucfirst($admin->role) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Tanggal Dibuat:</strong>
                                    <p class="text-muted">{{ $admin->created_at->format('d F Y H:i') }}</p>
                                </div>
                            </div>
                            
                            @if($admin->bio && $admin->bio != '-')
                            <div class="mb-3">
                                <strong>Bio:</strong>
                                <p class="text-muted">{{ $admin->bio }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line align-bottom me-1"></i> Kembali
                        </a>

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