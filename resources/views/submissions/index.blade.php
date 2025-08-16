@extends('layouts.master')

@section('title') Submissions @endsection

@section('css')
<!-- Additional CSS for submissions -->
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Submissions @endslot
        @slot('title') Data Submissions @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Data Submissions</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: '{{ session('success') }}',
                                showConfirmButton: false,
                                timer: 1500
                            });
                        </script>
                    @endif

                    <div class="listjs-table" id="submissionList">
                        <div class="row g-4 mb-3">
                            {{-- <div class="col-sm-auto">
                                <button type="button" class="btn btn-success add-btn" id="create-btn" onclick="location.href='{{ route('submissions.create') }}'" title="Add new submission">
                                    <i class="ri-add-line align-bottom me-1"></i> Create Submission
                                </button>
                            </div> --}}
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
                            <table class="table align-middle table-nowrap mb-0" id="submissionTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>User</th>
                                        <th>Challenge</th>
                                        <th>Flag</th>
                                        <th>Waktu Submit</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    @forelse ($submissions as $submission)
                                    <tr>
                                        <td class="no">{{ ($submissions->currentPage() - 1) * $submissions->perPage() + $loop->iteration }}</td>
                                        <td class="user">{{ $submission->users->name }}</td>
                                        <td class="challenge">{{ $submission->challenges->title }}</td>
                                        <td class="flag">{{ Str::limit($submission->flag, 15) }}</td>

                                        <td class="submitted-at">
                                            @if($submission->submitted_at)
                                                {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->is_correct == 1)
                                                <span class="badge bg-success">Correct</span>
                                            @else
                                                <span class="badge bg-danger">Incorrect</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('submissions.show', $submission->id) }}" class="btn btn-sm btn-primary show-item-btn" title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                {{-- <button type="button" class="btn btn-sm btn-danger remove-item-btn" title="Delete" onclick="confirmDelete('{{ route('submissions.destroy', $submission->id) }}')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button> --}}
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No submissions found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-end mt-3">
                                {{ $submissions->links('pagination::bootstrap-5') }}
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
                text: "This submission will be permanently deleted!",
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
            const rows = document.querySelectorAll('#submissionTable tbody tr');

            rows.forEach(row => {
                const user = row.querySelector('.user').textContent.toLowerCase();
                const challenge = row.querySelector('.challenge').textContent.toLowerCase();
                const flag = row.querySelector('.flag').textContent.toLowerCase();
                const status = row.querySelector('.status').textContent.toLowerCase();

                if (user.includes(searchValue) ||
                    challenge.includes(searchValue) ||
                    flag.includes(searchValue) ||
                    status.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection
