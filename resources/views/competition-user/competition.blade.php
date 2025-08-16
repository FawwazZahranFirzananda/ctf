@extends('layouts.layouts-horizontal')

@section('title') Competition @endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Competition @endslot
        @slot('title') Competition CTF @endslot
    @endcomponent

    <div class="container-fluid">
        <div class="row">
            @foreach($competitions as $competition)
                <div class="col-xl-4 col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="card-title">{{ $competition->title }}</h4>
                                <span class="badge bg-{{ $competition->is_active ? 'success' : 'danger' }}">
                                    {{ $competition->is_active ? 'Active' : 'Ended' }}
                                </span>
                            </div>
                            <p class="card-text">{{ Str::limit($competition->description, 150) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($competition->start_time)->format('M d, Y H:i') }} - 
                                    {{ \Carbon\Carbon::parse($competition->end_time)->format('M d, Y H:i') }}
                                </small>
                                
                                {{-- @foreach ($competitions as $competition)
                                    @if ($competition->has_joined)
                                        <button class="btn btn-secondary" disabled>Already Joined</button>
                                    @else
                                        <a href="{{ route('competition-user.detail', $competition->id) }}" class="btn btn-primary">
                                            Join Competition
                                        </a>
                                    @endif
                                @endforeach --}}

                                <div class="btn-group">
                                    @if ($competition->has_joined)
                                        <button class="btn btn-secondary" disabled>Already Joined</button>
                                    @else
                                        <a href="{{ route('competition-user.detail', $competition->id) }}" class="btn btn-primary">
                                            Join Competition
                                        </a>
                                    @endif
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('script')
<script src="{{ URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/dashboard-analytics.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection