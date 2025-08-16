@extends('layouts.master')

@section('title') Data Submission Competition @endsection

@section('css')
<!-- Additional CSS for competition submission -->
<style>
    .total-points {
        font-weight: bold;
        color: #28a745;
    }
</style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Kompetisi @endslot
        @slot('title') Data Submission Kompetisi @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Data Submission Kompetisi</h4>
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
                                        <th>Competition</th>
                                        <th>Participant</th>
                                        <th>Total Points</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody class="list form-check-all">
                                    @forelse ($submissions as $item)
                                    <tr>
                                        <td class="no">{{ ($submissions->currentPage() - 1) * $submissions->perPage() + $loop->iteration }}</td>
                                        <td class="competition">{{ $item->competition->title ?? 'N/A' }}</td>
                                        <td class="user">{{ $item->user->name ?? 'N/A' }}</td>

                                        <td class="total-points">{{ $item->total_points }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('competition-submissions.show', ['user_id' => $item->user_id, 'competition_id' => $item->competition_id]) }}"
                                                   class="btn btn-sm btn-primary"
                                                   title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                {{-- <button type="button" class="btn btn-sm btn-danger remove-item-btn"
                                                        title="Delete"
                                                        onclick="confirmDelete('{{ route('competition-submissions.destroy', $item->id) }}')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button> --}}

                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Tidak ada submission ditemukan</td>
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
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 1500
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                showConfirmButton: true
            });
        @endif

        // Function to show confirmation alert before delete
function confirmDelete(url) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Submission yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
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
                const competition = row.querySelector('.competition').textContent.toLowerCase();
                const user = row.querySelector('.user').textContent.toLowerCase();

                if (competition.includes(searchValue) || user.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection
