@extends('layouts.master')
@section('title') Dashboard Admin @endsection
@section('css')
    <link href="{{ URL::asset('build/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('build/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <!-- Chart CSS -->
    <link href="{{ URL::asset('build/libs/chartist/chartist.min.css') }}" rel="stylesheet">
    <style>
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.25rem 1.5rem;
        }
        .card-header h4 {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0;
        }
        .card-body {
            padding: 1.5rem;
        }
    </style>
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Dashboard @endslot
        @slot('title') Dashboard Admin @endslot
    @endcomponent

    <div class="row">
        <!-- Stats Cards -->
        <div class="col-xl-3 col-md-6">
            <!-- card -->
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                Total Users</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $stats['users'] }}</h4>
                            <a href="{{ route('users.index') }}" class="text-decoration-underline">View Users</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-info-subtle rounded fs-3">
                                <i class="ri-user-line text-info"></i>
                            </span>
                        </div>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div><!-- end col -->

        <div class="col-xl-3 col-md-6">
            <!-- card -->
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                Active Users</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $stats['active_users'] }}</h4>
                            <a href="{{ route('users.index') }}" class="text-decoration-underline">View Active</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-success-subtle rounded fs-3">
                                <i class="ri-user-heart-line text-success"></i>
                            </span>
                        </div>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div><!-- end col -->

        <div class="col-xl-3 col-md-6">
            <!-- card -->
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                Challenges</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $stats['challenges'] }}</h4>
                            <a href="{{ route('challenges.index') }}" class="text-decoration-underline">View All</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-warning-subtle rounded fs-3">
                                <i class="ri-flag-2-line text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div><!-- end col -->

        <div class="col-xl-3 col-md-6">
            <!-- card -->
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">
                                Submissions</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $stats['submissions'] }}</h4>
                            <a href="{{ route('submissions.index') }}" class="text-decoration-underline">View Submissions</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-danger-subtle rounded fs-3">
                                <i class="ri-send-plane-line text-danger"></i>
                            </span>
                        </div>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div><!-- end col -->
    </div>

    <div class="row">
        <!-- First Chart: User Registrations -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">User Registrations</h4>
                    <span class="badge bg-soft-primary">Monthly</span>
                </div>
                <div class="card-body pt-0">
                    <div id="user-registrations-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>

        <!-- Second Chart: Submission Trends -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Submission Trends</h4>
                    <span class="badge bg-soft-success">Weekly</span>
                </div>
                <div class="card-body pt-0">
                    <div id="submission-trends-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>

        <!-- Third Chart: Challenge Distribution -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Challenge Distribution</h4>
                    <span class="badge bg-soft-info">By Category</span>
                </div>
                <div class="card-body pt-0">
                    <div id="challenge-distribution-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Users -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Recent Users</h4>
                    <a href="{{ route('users.index') }}" class="text-muted">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">User</th>
                                    <th scope="col">Joined At</th>
                                    <th scope="col">Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities['users'] as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-2">
                                                @if($user && $user->avatar)
                                                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                                                         class="rounded-circle avatar-xs"
                                                         style="object-fit: cover; width: 32px; height: 32px;"
                                                         alt="{{ $user->name }}">
                                                @else
                                                    <div class="avatar-xs d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary"
                                                         style="width: 32px; height: 32px; font-weight: 600;">
                                                        {{ $user ? strtoupper(substr($user->name, 0, 1)) : '?' }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                {{ $user->name ?? 'Unknown User' }}
                                                <p class="mb-0 text-muted">{{ $user->email ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->created_at->diffForHumans() }}</td>
                                    <td>
                                        <span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'success' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Challenges -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Recent Challenges</h4>
                    <a href="{{ route('challenges.index') }}" class="text-muted">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless table-centered align-middle table-nowrap mb-0">
                            <thead class="text-muted table-light">
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Points</th>
                                    <th scope="col">Difficulty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities['challenges'] as $challenge)
                                <tr>
                                    <td>
                                        <a href="#" class="fw-medium">{{ $challenge->title }}</a>
                                    </td>
                                    <td>{{ $challenge->category->category_name ?? 'N/A' }}</td>
                                    <td>{{ $challenge->points }}</td>
                                    <td>
                                        <span class="badge bg-{{ 
                                            $challenge->difficulty == 'easy' ? 'success' : 
                                            ($challenge->difficulty == 'medium' ? 'warning' : 'danger') 
                                        }}">
                                            {{ ucfirst($challenge->difficulty) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Leaderboard -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Top Users</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless table-hover align-middle table-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Rank</th>
                                    <th>User</th>
                                    <th>Score</th>
                                    <th>Solved</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leaderboard as $index => $userStat)
                                <tr>
                                    <td>#{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-2">
                                                {{-- display avatars --}}
                                                @if($userStat->users && $userStat->users->avatar)
                                                    <img src="{{ asset('storage/' . $userStat->users->avatar) }}" 
                                                         class="rounded-circle avatar-xs"
                                                         style="object-fit: cover; width: 32px; height: 32px;"
                                                         alt="{{ $userStat->users->name }}">
                                                @else
                                                    <div class="avatar-xs d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-primary"
                                                         style="width: 32px; height: 32px; font-weight: 600;">
                                                        {{ $userStat->users ? strtoupper(substr($userStat->users->name, 0, 1)) : '?' }}
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                {{ optional($userStat->users)->name ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </td>
                                    
                                    
                                    <td>{{ $userStat->score }}</td>
                                    <td>{{ $userStat->challenges_solved }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Submissions -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Recent Submissions</h4>
                    <a href="{{ route('submissions.index') }}" class="text-muted">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless table-centered align-middle table-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>User</th>
                                    <th>Challenge</th>
                                    <th>Submitted</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities['submissions'] as $submission)
                                <tr>
                                    <td>{{ $submission->users->name }}</td>
                                    <td>{{ $submission->challenges->title }}</td>
                                    <td>{{ $submission->created_at->diffForHumans() }}</td>
                                    <td>
                                        @if($submission->is_correct == 1)
                                            <span class="badge bg-success">Correct</span>
                                        @else
                                            <span class="badge bg-danger">Incorrect</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
    </div>
@endsection

@section('script')
<script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modern color palette
            const colors = {
                primary: '#6366f1',
                secondary: '#8b5cf6',
                success: '#10b981',
                info: '#06b6d4',
                warning: '#f59e0b',
                danger: '#ef4444',
                dark: '#1e293b',
                light: '#f8fafc'
            };

            // User Registrations Chart
            var userRegistrationsOptions = {
                chart: {
                    height: 280,
                    type: 'line',
                    toolbar: {
                        show: true
                    },
                    zoom: {
                        enabled: false
                    },
                    sparkline: {
                        enabled: false
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800,
                        animateGradually: {
                            enabled: true,
                            delay: 150
                        },
                        dynamicAnimation: {
                            enabled: true,
                            speed: 350
                        }
                    }
                },
                series: [{
                    name: 'Registrations',
                    data: {!! json_encode(array_values($chartData['userRegistrations']->toArray())) !!}
                }],
                stroke: {
                    width: 3,
                    curve: 'smooth',
                    lineCap: 'round'
                },
                xaxis: {
                    categories: {!! json_encode(array_keys($chartData['userRegistrations']->toArray())) !!},
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '12px',
                            fontFamily: 'Inter, sans-serif'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '12px',
                            fontFamily: 'Inter, sans-serif'
                        }
                    }
                },
                grid: {
                    borderColor: '#e2e8f0',
                    strokeDashArray: 5,
                    padding: {
                        top: 0,
                        right: 0,
                        bottom: 0,
                        left: 0
                    }
                },
                colors: [colors.primary],
                markers: {
                    size: 5,
                    colors: colors.primary,
                    strokeColors: '#fff',
                    strokeWidth: 2,
                    hover: {
                        size: 7
                    }
                },
                tooltip: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Inter, sans-serif'
                    },
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return val + " users";
                        }
                    }
                }
            };

            var userRegistrationsChart = new ApexCharts(
                document.querySelector("#user-registrations-chart"),
                userRegistrationsOptions
            );
            userRegistrationsChart.render();

            // Submission Trends Chart
            var submissionTrendsOptions = {
                chart: {
                    height: 280,
                    type: 'area',
                    toolbar: {
                        show: true
                    },
                    zoom: {
                        enabled: false
                    },
                    animations: {
                        enabled: true
                    }
                },
                series: [{
                    name: 'Submissions',
                    data: {!! json_encode(array_values($chartData['submissionTrends']->toArray())) !!}
                }],
                stroke: {
                    width: 3,
                    curve: 'smooth'
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.7,
                        opacityTo: 0.3,
                        stops: [0, 90, 100]
                    }
                },
                xaxis: {
                    categories: {!! json_encode(array_keys($chartData['submissionTrends']->toArray())) !!},
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '12px',
                            fontFamily: 'Inter, sans-serif'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '12px',
                            fontFamily: 'Inter, sans-serif'
                        }
                    }
                },
                grid: {
                    borderColor: '#e2e8f0',
                    strokeDashArray: 5
                },
                colors: [colors.success],
                tooltip: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Inter, sans-serif'
                    },
                    theme: 'light',
                    y: {
                        formatter: function(val) {
                            return val + " submissions";
                        }
                    }
                }
            };

            var submissionTrendsChart = new ApexCharts(
                document.querySelector("#submission-trends-chart"),
                submissionTrendsOptions
            );
            submissionTrendsChart.render();

            // Challenge Distribution Chart
            // Challenge Distribution Chart
var challengeDistributionOptions = {
    chart: {
        height: 310,
        type: 'donut',
        toolbar: {
            show: true
        },
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800
        },
        events: {
            dataPointMouseEnter: function(event, chartContext, config) {
                // This ensures hover works properly
            }
        }
    },
    series: {!! json_encode(array_values($chartData['challengeDistribution']->toArray())) !!},
    labels: {!! json_encode(array_keys($chartData['challengeDistribution']->toArray())) !!},
    colors: [colors.primary, colors.secondary, colors.success, colors.warning, colors.danger],
    stroke: {
        width: 2,
        colors: ['#fff']
    },
    plotOptions: {
        pie: {
            donut: {
                size: '65%',
                labels: {
                    show: true,
                    value: {
                        fontSize: '20px',
                        fontFamily: 'Inter, sans-serif',
                        fontWeight: 700,
                        color: '#1e293b'
                    }
                }
            }
        }
    },
    dataLabels: {
        enabled: false
    },
    legend: {
        position: 'bottom',
        horizontalAlign: 'center',
        fontSize: '12px',
        fontFamily: 'Inter, sans-serif',
        fontWeight: 400,
        markers: {
            width: 10,
            height: 10,
            radius: 5
        },
        itemMargin: {
            horizontal: 10,
            vertical: 5
        }
    },
    tooltip: {
        enabled: true,
        fillSeriesColor: false,
        custom: function({ series, seriesIndex, dataPointIndex, w }) {
            const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
            const percentage = Math.round((series[seriesIndex] / total) * 100);
            return `<div class="apexcharts-tooltip-custom">
                <div class="tooltip-header">
                    <span class="color-badge" style="background:${w.config.colors[seriesIndex]};"></span>
                    ${w.config.labels[seriesIndex]}
                </div>
                <div class="tooltip-content">
                    ${series[seriesIndex]} challenges (${percentage}%)
                </div>
            </div>`;
        },
        style: {
            fontSize: '14px',
            fontFamily: 'Inter, sans-serif'
        }
    },
    states: {
        hover: {
            filter: {
                type: 'darken',
                value: 0.1
            }
        }
    }
};

// Add some CSS for the tooltip
document.head.insertAdjacentHTML('beforeend', `
<style>
.apexcharts-tooltip-custom {
    padding: 8px 12px;
    background: #fff;
    border-radius: 6px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.apexcharts-tooltip-custom .tooltip-header {
    display: flex;
    align-items: center;
    font-weight: 600;
    margin-bottom: 4px;
}
.apexcharts-tooltip-custom .color-badge {
    width: 12px;
    height: 12px;
    border-radius: 3px;
    display: inline-block;
    margin-right: 8px;
}
.apexcharts-tooltip-custom .tooltip-content {
    color: #64748b;
}
</style>
`);

var challengeDistributionChart = new ApexCharts(
    document.querySelector("#challenge-distribution-chart"),
    challengeDistributionOptions
);
challengeDistributionChart.render();
        });
    </script>
    <script src="{{ URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/dashboard-analytics.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Initialize any tables that need datatables
            $('.table').DataTable({
                responsive: true,
                paging: false,
                searching: false,
                info: false
            });
        });
    </script>
@endsection

