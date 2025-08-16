@extends('layouts.master')

@section('title') Challenges @endsection

@section('css')
<!-- Additional CSS for challenges -->
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Challenges @endslot
        @slot('title') Data Challenges @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Data Challenges</h4>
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

                    <div class="listjs-table" id="challengeList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                <button type="button" class="btn btn-success add-btn" id="create-btn" onclick="location.href='{{ route('challenges.create') }}'" title="Add new challenge">
                                    <i class="ri-add-line align-bottom me-1"></i> Buat Challenge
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
                            <table class="table align-middle table-nowrap mb-0" id="challengeTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Points</th>
                                        <th>Difficulty</th>
                                        <th>Total Solved</th>
                                        <th>Total Failed</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody class="list form-check-all">
                                    @forelse ($challenges as $item)
                                    <tr>
                                        <td class="no">{{ ($challenges->currentPage() - 1) * $challenges->perPage() + $loop->iteration }}</td>
                                        <td class="title">{{ $item->title }}</td>
                                        <td class="category">{{ $item->category->category_name ?? '-' }}</td>
                                        <td class="points">{{ $item->points }}</td>
                                        <td class="difficulty">
                                            @if($item->difficulty == 'easy')
                                                <span class="badge bg-success">Easy</span>
                                            @elseif($item->difficulty == 'medium')
                                                <span class="badge bg-warning">Medium</span>
                                            @else
                                                <span class="badge bg-danger">Hard</span>
                                            @endif
                                        </td>

                                        {{-- total_solved --}}
                                        <td class="total_solved">{{ $item->solved_count ?? '0' }}</td>
                                        {{-- total_failed --}}
                                        <td class="total_failed">{{ $item->failed_count ?? '0' }}</td>
                                        {{-- status --}}
                                        <td class="status">
                                            @if($item->is_hidden)
                                                <span class="badge bg-secondary">Tersembunyi</span>
                                            @else
                                                <span class="badge bg-primary">Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('challenges.edit', $item->id) }}" class="btn btn-sm btn-success edit-item-btn" title="Edit">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <a href="{{ route('challenges.show', $item->id) }}" class="btn btn-sm btn-primary show-item-btn" title="View">
                                                    <i class="ri-eye-line"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger remove-item-btn" title="Delete" onclick="confirmDelete('{{ route('challenges.destroy', $item->id) }}')">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Tidak ada challenge ditemukan</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-end mt-3">
                                {{ $challenges->links('pagination::bootstrap-5') }}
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

        // Function to show confirmation alert before delete
        function confirmDelete(url) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Challenge yang dihapus tidak dapat dikembalikan!",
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
            const rows = document.querySelectorAll('#challengeTable tbody tr');

            rows.forEach(row => {
                const title = row.querySelector('.title').textContent.toLowerCase();
                const category = row.querySelector('.category').textContent.toLowerCase();
                const points = row.querySelector('.points').textContent.toLowerCase();
                const difficulty = row.querySelector('.difficulty').textContent.toLowerCase();

                if (title.includes(searchValue) || category.includes(searchValue) ||
                    points.includes(searchValue) || difficulty.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection
