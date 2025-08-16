@extends('layouts.layouts-horizontal')

@section('title') Leaderboard @endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Leaderboard@endslot
        @slot('title') Leaderboard @endslot
    @endcomponent

    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Top 10 Users</h4>
                </div>
                <div class="card-body">
                    <div id="top-users-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Score Distribution</h4>
                </div>
                <div class="card-body">
                    <div id="score-distribution-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($currentUserStats)
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-trophy me-2"></i>
                                    Score: <strong>{{ number_format($currentUserStats->score) }}</strong> |
                                    Challenges Solved: <strong>{{ $currentUserStats->challenges_solved }}</strong>
                                </div>

                                <div>
                                    @if($currentUserStats->category == 'Advanced')
                                        <span class="badge bg-warning">Top Performer</span>
                                    @elseif($currentUserStats->category == 'Intermediate')
                                        <span class="badge bg-success">High Rank</span>
                                    @else
                                        <span class="badge bg-primary">Mid Rank</span>
                                    @endif
                                </div>
                            </div>

                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Rank</th>
                                    <th>User</th>
                                    <th>Score</th>
                                    <th>Challenges Solved</th>
                                    <th>Category</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leaderboard as $index => $stats)
                                    <tr class="{{ $stats->user_id === optional($currentUser)->id ? 'table-active' : '' }}">
                                        <td>{{ $leaderboard->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($stats->users->avatar)
                                                    <img src="{{ asset('storage/avatars/' . basename($stats->users->avatar)) }}"
                                                         class="rounded-circle avatar-xs me-2"
                                                         alt="{{ $stats->users->name }}"
                                                         onerror="this.onerror=null;this.src='{{ asset('build/images/users/avatar-1.jpg') }}'">
                                                @else
                                                    <img src="{{ asset('build/images/users/avatar-1.jpg') }}"
                                                         class="rounded-circle avatar-xs me-2"
                                                         alt="{{ $stats->users->name }}">
                                                @endif
                                                <div>
                                                    <h5 class="font-size-14 mb-0">{{ $stats->users->name }}</h5>
                                                    <p class="text-muted mb-0 font-size-12">{{ '@' . Str::slug($stats->users->name, '') }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($stats->score) }}</td>
                                        <td>{{ $stats->challenges_solved }}</td>
                                        <td>
                                            {{-- Badge untuk kategori --}}
                                        <span class="badge
                                        @if($stats->category == 'Advanced') bg-danger
                                        @elseif($stats->category == 'Intermediate') bg-warning
                                        @else bg-success
                                        @endif">
                                        {{ $stats->category }}
                                        </span>



                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- <div class="mt-3">
                        {{ $leaderboard->links('pagination::bootstrap-5') }}
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- Apex Charts -->
    <script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/dashboard-analytics.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Top Users Chart
            var topUsersOptions = {
                series: [{
                    name: 'Score',
                    data: [
                        @foreach($topUsers as $user)
                            {{ $user->score }},
                        @endforeach
                    ]
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: true,
                    }
                },
                colors: ['#3b5de7'],
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: [
                        @foreach($topUsers as $user)
                            '{{ Str::limit($user->users->name, 15) }}',
                        @endforeach
                    ],
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " points"
                        }
                    }
                }
            };

            var topUsersChart = new ApexCharts(document.querySelector("#top-users-chart"), topUsersOptions);
            topUsersChart.render();

            // Score Distribution Chart
            var scoreDistributionOptions = {
                series: [{
                    name: 'Users',
                    data: [
                        @foreach($scoreDistribution as $range => $count)
                            {{ $count }},
                        @endforeach
                    ]
                }],
                chart: {
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        columnWidth: '80%',
                    }
                },
                colors: ['#45cb85'],
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: [
                        @foreach($scoreDistribution as $range => $count)
                            '{{ $range }}',
                        @endforeach
                    ],
                },
                yaxis: {
                    title: {
                        text: 'Number of Users'
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + " users"
                        }
                    }
                }
            };

            var scoreDistributionChart = new ApexCharts(document.querySelector("#score-distribution-chart"), scoreDistributionOptions);
            scoreDistributionChart.render();
        });
    </script>
@endsection

