@extends('layouts.master')
@section('title', 'Detail Announcement')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Announcement @endslot
@slot('title') Detail Announcement @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Detail Announcement</h4>
                        @if($announcement->is_pinned)
                            <span class="badge bg-warning fs-6">
                                <i class="ri-pushpin-line align-middle"></i> Pinned
                            </span>
                        @endif
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            Dibuat oleh: <strong>{{ $announcement->user->name  ?? "No Author"}}</strong> | 
                            Tanggal: <strong>{{ $announcement->created_at->format('d M Y H:i') }}</strong>
                            @if($announcement->updated_at != $announcement->created_at)
                                | Terakhir diupdate: <strong>{{ $announcement->updated_at->format('d M Y H:i') }}</strong>
                            @endif
                        </small>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="mb-4">
                        <h3 class="text-primary">{{ $announcement->title }}</h3>
                    </div>
                    
                    <div class="mb-4 p-3 border rounded bg-light">
                        {!! $announcement->content !!}
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('announcements.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line align-middle"></i> Kembali ke Daftar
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