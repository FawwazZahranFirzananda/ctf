@extends('layouts.layouts-horizontal')

@section('title') Learning Materials @endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Learning Materials @endslot
        @slot('li_2') Detail @endslot
        @slot('title') {{ $learningMaterial->name }} @endslot
    @endcomponent

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-shrink-0 me-4">
                            @if($learningMaterial->file_url)
                            <img src="{{ asset('storage/'.$learningMaterial->file_url) }}" 
                                 alt="{{ $learningMaterial->name }}"
                                 class="avatar-lg">
                            @else
                            <div class="avatar-lg bg-light rounded">
                                <i class="fas fa-book h1 m-0 text-muted"></i>
                            </div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <h4 class="mb-3">{{ $learningMaterial->name }}</h4>
                            <p class="text-muted">{{ $learningMaterial->overview }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Learning Content</h4>
                    <p class="card-title-desc">Click on each title to view details</p>

                    <div class="accordion" id="learningAccordion">
                        @foreach($learningDetails as $index => $detail)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $index }}">
                                <button class="accordion-button @if($index != 0) collapsed @endif" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#collapse{{ $index }}" 
                                        aria-expanded="@if($index == 0) true @else false @endif" 
                                        aria-controls="collapse{{ $index }}">
                                    {{ $detail->title }}
                                </button>
                            </h2>
                            <div id="collapse{{ $index }}" 
                                 class="accordion-collapse collapse @if($index == 0) show @endif" 
                                 aria-labelledby="heading{{ $index }}" 
                                 data-bs-parent="#learningAccordion">
                                <div class="accordion-body">
                                    {!! nl2br(e($detail->description)) !!}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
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