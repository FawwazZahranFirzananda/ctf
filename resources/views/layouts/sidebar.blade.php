<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="index" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="44">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/logo-dark.png') }}" alt="" height="34">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="44">
            </span>
            <span class="logo-lg">
                <img src="{{ URL::asset('build/images/logo-light.png') }}" alt="" height="34">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span>@lang('translation.menu')</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard') }}">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>

                {{-- dashboard.user --}}
                {{-- @if(Auth::check() && Auth::user()->isUser())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('dashboard.user') }}">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>
                @endif --}}

                {{-- userChallenges.index --}}
                @if(Auth::check() && Auth::user()->isUser())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('userChallenges.index') }}">
                        <i class="ri-gamepad-line"></i> <span>CTF Challenges</span>
                    </a>
                </li>
                @endif


                {{-- make menu announcements.index --}}

                @if(Auth::check() && Auth::user()->isAdmin())
                {{-- Data Announcement --}}
                <li class="nav-item">
                    <a href="{{ route('announcements.index') }}" class="nav-link menu-link">
                        <i class="ri-megaphone-line"></i> <span>Data Announcement</span>
                    </a>
                </li>

                {{-- Data Kategori --}}
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link menu-link">
                        <i class="ri-folder-3-line"></i> <span>Data Kategori</span>
                    </a>
                </li>
            @endif


                {{-- make menu challenges.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('challenges.index') }}">
                        <i class="ri-gamepad-line"></i> <span>Data Challenges</span>
                    </a>
                </li>
                @endif

                {{-- make menu submissions.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('submissions.index') }}">
                        <i class="ri-file-list-3-line"></i> <span>Data Submissions</span>
                    </a>
                </li>
                @endif

                {{-- learning.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('learning.index') }}">
                        <i class="ri-book-2-line"></i> <span>Data Learning</span>
                    </a>
                </li>
                @endif

                {{-- competitions.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('competitions.index') }}">
                        <i class="ri-trophy-line"></i> <span>Data Competitions</span>
                    </a>
                </li>
                @endif

                {{-- competition-submissions.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('competition-submissions.index') }}">
                        <i class="ri-file-list-3-line"></i> <span>Data Submission Competition</span>
                    </a>
                </li>
                @endif

                {{-- learning.user --}}
                @if(Auth::check() && Auth::user()->isUser())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('learning.user') }}">
                        <i class="ri-book-2-line"></i> <span>Learning Materials</span>
                    </a>
                </li>
                @endif

                {{-- competition-user.index --}}
                @if(Auth::check() && Auth::user()->isUser())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('competition-user.index') }}">
                        <i class="ri-trophy-line"></i> <span>Competition CTF</span>
                    </a>
                </li>
                @endif

                {{-- leaderboard --}}
                @if(Auth::check() && Auth::user()->isUser())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('leaderboard') }}">
                        <i class="ri-bar-chart-2-line"></i> <span>Leaderboard</span>
                    </a>
                </li>
                @endif

                {{-- users.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('users.index') }}">
                        <i class="ri-group-line"></i> <span>Data Users</span>
                    </a>
                </li>
                @endif

                {{-- make menu tags.index --}}
                @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('admin.index') }}">
                        <i class="ri-user-3-line"></i> <span>Data Admin</span>
                    </a>
                </li>
                @endif

                {{-- make menu categories.index --}}

                {{-- user_stats.index --}}
                {{-- @if(Auth::check() && Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link menu-link" href="{{ route('user_stats.index') }}">
                        <i class="ri-bar-chart-line"></i> <span>User Statistics</span>
                    </a>
                </li>
                @endif --}}

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
{{-- <div class="vertical-overlay"></div> --}}
