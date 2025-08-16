@extends('layouts.master')
@section('title', 'Detail User')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Users @endslot
    @slot('title') Detail User @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Detail Informasi User</h4>
                    
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="avatar-xxl bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                    <span class="display-4 text-primary">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-9">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Nama Lengkap:</strong>
                                    <p class="text-muted">{{ $user->name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Email:</strong>
                                    <p class="text-muted">{{ $user->email }}</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Role:</strong>
                                    <p>
                                        <span class="badge bg-{{ $user->role == 'admin' ? 'success' : 'primary' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Tanggal Dibuat:</strong>
                                    <p class="text-muted">{{ $user->created_at->format('d F Y H:i') }}</p>
                                </div>
                            </div>
                            
                            <!-- User Stats Section -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <strong>Score:</strong>
                                    <p class="text-muted">{{ $user->userStats->score ?? 0 }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Rank:</strong>
                                    <p class="text-muted">{{ $user->userStats->rank ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <strong>Challenges Solved:</strong>
                                    <p class="text-muted">{{ $user->userStats->challenges_solved ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="ri-arrow-left-line align-bottom me-1"></i> Kembali
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Function to show confirmation alert before delete
    function confirmDelete(url) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "User yang dihapus tidak dapat dikembalikan!",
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
</script>
@endsection