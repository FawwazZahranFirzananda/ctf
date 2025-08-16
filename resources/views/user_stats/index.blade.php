@extends('layouts.master')

@section('title') User Stats @endsection

@section('css')
<!-- Additional CSS for user stats -->
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Statistics @endslot
        @slot('title') User Statistics @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">User Statistics</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: '{{ session('success') }}',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        </script>
                    @endif

                    <div class="listjs-table" id="userStatsList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm">
                                <div class="d-flex justify-content-sm-end">
                                    <div class="search-box ms-2">
                                        <input type="text" class="form-control search" placeholder="Search..." id="searchInput">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive table-card mt-3 mb-1">
                            <table class="table align-middle table-nowrap mb-0" id="userStatsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>User</th>
                                        <th>Score</th>
                                        <th>Rank</th>
                                        <th>Challenges Solved</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    @forelse ($userStats as $stat)
                                    <tr>
                                        <td class="no">{{ ($userStats->currentPage() - 1) * $userStats->perPage() + $loop->iteration }}</td>
                                        <td class="user">{{ $stat->users->name ?? 'N/A' }}</td>
                                        <td class="score">{{ $stat->score }}</td>
                                        <td class="rank">{{ $stat->rank }}</td>
                                        <td class="challenges">{{ $stat->challenges_solved }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('user_stats.show', $stat->id) }}" class="btn btn-sm btn-primary show-item-btn" title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger remove-item-btn" title="Delete" onclick="confirmDelete('{{ route('user_stats.destroy', $stat->id) }}')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No user statistics found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-end mt-3">
                                {{ $userStats->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div><!-- end card body -->
            </div><!-- end card -->
        </div>
    </div>
@endsection

@section('script')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Check for session success message and show SweetAlert
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500
            });
        @endif

        // Function to show confirmation alert before delete
        function confirmDelete(url) {
            Swal.fire({
                title: 'Are you sure?',
                text: "User statistics will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create a form dynamically and submit it
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;

                    let csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';

                    let methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';

                    form.appendChild(csrfToken);
                    form.appendChild(methodField);
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#userStatsTable tbody tr');
            
            rows.forEach(row => {
                const user = row.querySelector('.user').textContent.toLowerCase();
                const score = row.querySelector('.score').textContent.toLowerCase();
                const rank = row.querySelector('.rank').textContent.toLowerCase();
                const challenges = row.querySelector('.challenges').textContent.toLowerCase();
                
                if (user.includes(searchValue) || score.includes(searchValue) || 
                    rank.includes(searchValue) || challenges.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection