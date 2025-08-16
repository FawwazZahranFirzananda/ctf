@extends('layouts.master')
@section('title', 'Detail Learning')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Learning @endslot
    @slot('title') Detail Learning @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Detail Informasi Learning</h4>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Nama Learning:</strong>
                                <p class="text-muted">{{ $learning->name }}</p>
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <p class="text-muted">
                                    @if($learning->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>File:</strong>
                                @if($learning->file_url)
                                    <p class="text-muted">
                                        <a href="{{ asset('storage/'.$learning->file_url) }}" 
                                           class="btn btn-sm btn-info" 
                                           download>
                                            <i class="fas fa-file-download"></i> Download File
                                        </a>
                                    </p>
                                @else
                                    <p class="text-muted">Tidak ada file</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Overview:</strong>
                        <p class="text-muted">{{ $learning->overview }}</p>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="mb-3">Learning Details</h5>
                    
                    @if($learning->learningDetails->count() > 0)
                        <div class="accordion" id="learningDetailsAccordion">
                            @foreach($learning->learningDetails as $index => $detail)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $index }}">
                                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" 
                                                type="button" 
                                                data-bs-toggle="collapse" 
                                                data-bs-target="#collapse{{ $index }}" 
                                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" 
                                                aria-controls="collapse{{ $index }}">
                                            {{ $detail->title }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $index }}" 
                                         class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" 
                                         aria-labelledby="heading{{ $index }}" 
                                         data-bs-parent="#learningDetailsAccordion">
                                        <div class="accordion-body">
                                            {!! nl2br(e($detail->description)) !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            Belum ada detail learning yang ditambahkan
                        </div>
                    @endif
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('learning.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <div>
                            <a href="{{ route('learning.edit', $learning->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ route('learning.destroy', $learning->id) }}')">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Function to show confirmation alert before delete
    function confirmDelete(url) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data learning yang dihapus tidak dapat dikembalikan!",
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