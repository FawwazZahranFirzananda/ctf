@extends('layouts.master')
@section('title', 'Competition Details')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Competitions @endslot
    @slot('title') Competition Details @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Competition Details: {{ $competition->title }}</h4>
                </div>
                <div class="card-body">
                    <!-- Basic Competition Information -->
                    <div class="mb-4">
                        <h5 class="mb-3">General Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Title</label>
                                <p>{{ $competition->title }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <p>
                                    @if($competition->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description</label>
                            <p>{{ $competition->description ?? 'No description provided' }}</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Start Time</label>
                                <p>{{ \Carbon\Carbon::parse($competition->start_time)->format('Y-m-d H:i:s') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">End Time</label>
                                <p>{{ \Carbon\Carbon::parse($competition->end_time)->format('Y-m-d H:i:s') }}</p>
                            </div>
                        </div>
                        
                        @if($competition->password)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password Protected</label>
                            <p>Yes</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Competition Challenges -->
                    <div class="mb-4">
                        <h5 class="mb-3">Competition Challenges</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Points</th>
                                        <th>Flag</th>
                                        <th>Status</th>
                                        <th>Attachment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($competition->details as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            {{ $detail->title }}
                                            @if($detail->is_hidden)
                                                <span class="badge bg-warning ms-2">Hidden</span>
                                            @endif
                                        </td>
                                        <td>{{ $detail->points }}</td>
                                        <td>
                                            <code>{{ $detail->flag }}</code>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $detail->is_hidden ? 'secondary' : 'primary' }}">
                                                {{ $detail->is_hidden ? 'Hidden' : 'Visible' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($detail->file_url)
                                                <a href="{{ Storage::url($detail->file_url) }}" 
                                                   class="btn btn-sm btn-outline-primary"
                                                   target="_blank">
                                                    <i class="mdi mdi-download"></i> Download
                                                </a>
                                            @else
                                                <span class="text-muted">None</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <a href="{{ route('competitions.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left me-1"></i> Back to List
                            </a>
                        </div>
                        <div>
                            @can('edit-competitions')
                            <a href="{{ route('competitions.edit', $competition->id) }}" class="btn btn-primary me-2">
                                <i class="mdi mdi-pencil me-1"></i> Edit
                            </a>
                            @endcan
                            
                            @can('delete-competitions')
                            <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ route('competitions.destroy', $competition->id) }}')">
                                <i class="mdi mdi-delete me-1"></i> Delete
                            </button>
                            @endcan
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
<script>
    function confirmDelete(url) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This competition and all its challenges will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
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