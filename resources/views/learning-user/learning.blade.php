@extends('layouts.layouts-horizontal')

@section('title') Learning Materials @endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Dashboard @endslot
        @slot('title') Learning Materials @endslot
    @endcomponent

    <div class="row">
        @foreach($learningMaterials as $material)
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-shrink-0 me-4">
                            @if($material->file_url)
                            <img src="{{ asset('storage/'.$material->file_url) }}" 
                                 alt="{{ $material->name }}"
                                 class="avatar-md">
                            @else
                            <div class="avatar-md bg-light rounded">
                                <i class="fas fa-book h1 m-0 text-muted"></i>
                            </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h5 class="text-truncate font-size-15">{{ $material->name }}</h5>
                            <p class="text-muted mb-4">{{ Str::limit($material->overview, 80) }}</p>
                            <div class="d-flex">
                                <a href="{{ route('learning.detail', $material->id) }}" class="btn btn-primary btn-sm">View Details</a>                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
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