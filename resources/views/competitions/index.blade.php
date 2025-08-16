@extends('layouts.master')

@section('title') Competitions @endsection

@section('css')
<!-- Additional CSS for competitions -->
<style>
    .active-competition {
        background-color: rgba(40, 167, 69, 0.1);
    }
    .upcoming-competition {
        background-color: rgba(23, 162, 184, 0.1);
    }
    .ended-competition {
        background-color: rgba(108, 117, 125, 0.1);
    }
</style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Competitions @endslot
        @slot('title') Data Competitions @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Data Competitions</h4>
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

                    <div class="listjs-table" id="competitionList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                <button type="button" class="btn btn-success add-btn" id="create-btn" onclick="location.href='{{ route('competitions.create') }}'" title="Add new competition">
                                    <i class="ri-add-line align-bottom me-1"></i> Create Competition
                                </button>
                            </div>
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
                            <table class="table align-middle table-nowrap mb-0" id="competitionTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Title</th>
                                        {{-- <th>Status</th> --}}
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Challenges</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    @forelse ($competitions as $competition)
                                    @php
                                        $now = now();
                                        $start = \Carbon\Carbon::parse($competition->start_time);
                                        $end = \Carbon\Carbon::parse($competition->end_time);
                                        $rowClass = '';
                                        $status = '';

                                        if ($now < $start) {
                                            $rowClass = 'upcoming-competition';
                                            $status = 'Upcoming';
                                        } elseif ($now >= $start && $now <= $end) {
                                            $rowClass = 'active-competition';
                                            $status = 'Active';
                                        } else {
                                            $rowClass = 'ended-competition';
                                            $status = 'Ended';
                                        }
                                    @endphp
                                    <tr class="{{ $rowClass }}">
                                        <td class="no">{{ ($competitions->currentPage() - 1) * $competitions->perPage() + $loop->iteration }}</td>
                                        <td class="title">{{ $competition->title }}</td>
                                        {{-- <td>
                                            <span class="badge
                                                @if($status == 'Active') bg-success
                                                @elseif($status == 'Upcoming') bg-info
                                                @else bg-secondary @endif">
                                                {{ $status }}
                                            </span>

                                        </td> --}}
                                        <td>{{ $start->format('d M Y H:i') }}</td>
                                        <td>{{ $end->format('d M Y H:i') }}</td>
                                        <td>{{ $competition->details->count() }}</td>
                                        <td>
                                            @if($competition->is_active == 1)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif

                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('competitions.edit', $competition->id) }}" class="btn btn-sm btn-success edit-item-btn" title="Edit">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <a href="{{ route('competitions.show', $competition->id) }}" class="btn btn-sm btn-primary show-item-btn" title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger remove-item-btn" title="Delete" onclick="confirmDelete('{{ route('competitions.destroy', $competition->id) }}')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No competitions found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-end mt-3">
                                {{ $competitions->links('pagination::bootstrap-5') }}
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/dashboard-analytics.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>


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
                text: "This competition and all its challenges will be deleted!",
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
            const rows = document.querySelectorAll('#competitionTable tbody tr');

            rows.forEach(row => {
                const title = row.querySelector('.title').textContent.toLowerCase();
                const status = row.querySelector('td:nth-child(3)').textContent.toLowerCase();

                if (title.includes(searchValue) || status.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection
