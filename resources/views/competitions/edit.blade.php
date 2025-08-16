@extends('layouts.master')
@section('title', 'Edit Competition')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Competitions @endslot
@slot('title') Edit Competition @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Competition: {{ $competition->title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('competitions.update', $competition->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Basic Competition Information -->
                        <div class="mb-4">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Competition Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $competition->title) }}" required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3">{{ old('description', $competition->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Date Range -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" 
                                           id="start_time" name="start_time" 
                                           value="{{ old('start_time', isset($competition->start_time) ? (\Carbon\Carbon::parse($competition->start_time)->format('Y-m-d\TH:i')) : '') }}" 
                                           required>
                                    @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" 
                                           id="end_time" name="end_time" 
                                           value="{{ old('end_time', isset($competition->end_time) ? (\Carbon\Carbon::parse($competition->end_time)->format('Y-m-d\TH:i')) : '') }}" 
                                           required>
                                    @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Status and Password -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="is_active" class="form-label">Status</label>
                                    <select class="form-select @error('is_active') is-invalid @enderror" 
                                            id="is_active" name="is_active" required>
                                        <option value="1" {{ old('is_active', $competition->is_active) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('is_active', $competition->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password (Optional)</label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" value="{{ old('password', $competition->password) }}">
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Competition Details -->
                        <div class="mb-4">
                            <h5 class="mb-3">Competition Challenges</h5>
                            <div id="details-container">
                                @foreach($competition->details as $index => $detail)
                                <div class="detail-item card mb-3">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <span>Challenge #{{ $index + 1 }}</span>
                                        @if($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger remove-detail">Remove</button>
                                        @else
                                        <button type="button" class="btn btn-sm btn-danger remove-detail" style="display: none;">Remove</button>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <input type="hidden" name="details[{{ $index }}][id]" value="{{ $detail->id }}">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="details[{{ $index }}][title]" class="form-label">Title</label>
                                                <input type="text" class="form-control" name="details[{{ $index }}][title]" 
                                                       value="{{ old("details.$index.title", $detail->title) }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="details[{{ $index }}][points]" class="form-label">Points</label>
                                                <input type="number" class="form-control" name="details[{{ $index }}][points]" 
                                                       value="{{ old("details.$index.points", $detail->points) }}" min="0" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="details[{{ $index }}][description]" class="form-label">Description</label>
                                            <textarea class="form-control" name="details[{{ $index }}][description]" rows="2">{{ old("details.$index.description", $detail->description) }}</textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="details[{{ $index }}][flag]" class="form-label">Flag</label>
                                                <input type="text" class="form-control" name="details[{{ $index }}][flag]" 
                                                       value="{{ old("details.$index.flag", $detail->flag) }}" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="details[{{ $index }}][order]" class="form-label">Order</label>
                                                <input type="number" class="form-control" name="details[{{ $index }}][order]" 
                                                       value="{{ old("details.$index.order", $detail->order) }}" min="0" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="details[{{ $index }}][is_hidden]" id="details[{{ $index }}][is_hidden]"
                                                           {{ old("details.$index.is_hidden", $detail->is_hidden) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="details[{{ $index }}][is_hidden]">
                                                        Hidden Challenge
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="details[{{ $index }}][file_url]" class="form-label">File (Optional)</label>
                                                <input type="file" class="form-control" name="details[{{ $index }}][file_url]">
                                                @if($detail->file_url)
                                                <div class="mt-3" id="currentFileWrapper_{{ $index }}">
                                                    <strong>Attachment:</strong>
                                                    <div class="border p-2 rounded bg-light mt-1">
                                                        <a href="{{ Storage::url($detail->file_url) }}" 
                                                           class="btn btn-outline-primary btn-sm"
                                                           target="_blank">
                                                            <i class="mdi mdi-download"></i> Download File
                                                        </a>
                                                        <small class="text-muted ms-2">
                                                            @if(file_exists(storage_path('app/public/' . $detail->file_url)))
                                                                ({{ round(filesize(storage_path('app/public/' . $detail->file_url)) / 1024, 2) }} KB)
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <button type="button" id="add-detail" class="btn btn-secondary mt-2">
                                <i class="mdi mdi-plus"></i> Add Another Challenge
                            </button>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update Competition</button>
                            <a href="{{ route('competitions.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Competition updated successfully',
            text: '{{ session('success') }}',
        });
    @endif
    
    // Handle dynamic details fields
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('details-container');
        const addButton = document.getElementById('add-detail');
        let detailCount = {{ count($competition->details) }};
        
        // Add new detail field
        addButton.addEventListener('click', function() {
            const template = document.querySelector('.detail-item');
            const newItem = template.cloneNode(true);
            detailCount++;
            
            // Update all names, IDs, and labels
            const inputs = newItem.querySelectorAll('[name]');
            inputs.forEach(input => {
                const name = input.getAttribute('name').replace(/\[\d+\]/g, `[${detailCount - 1}]`);
                input.setAttribute('name', name);
                
                // Update IDs if they exist
                if (input.id) {
                    const id = input.id.replace(/\[\d+\]/g, `[${detailCount - 1}]`);
                    input.setAttribute('id', id);
                }
                
                // Clear values except for the template structure
                if (input.type !== 'checkbox' && input.type !== 'hidden' && input.type !== 'button') {
                    input.value = '';
                }
                
                if (input.type === 'checkbox') {
                    input.checked = false;
                }
            });
            
            // Update labels 'for' attributes
            const labels = newItem.querySelectorAll('label');
            labels.forEach(label => {
                if (label.getAttribute('for')) {
                    const forAttr = label.getAttribute('for').replace(/\[\d+\]/g, `[${detailCount - 1}]`);
                    label.setAttribute('for', forAttr);
                }
            });
            
            // Update challenge number
            newItem.querySelector('.card-header span').textContent = `Challenge #${detailCount}`;
            
            // Remove any existing hidden ID field (for new items)
            const hiddenId = newItem.querySelector('input[type="hidden"][name*="[id]"]');
            if (hiddenId) {
                hiddenId.remove();
            }
            
            // Show remove button and add functionality
            const removeBtn = newItem.querySelector('.remove-detail');
            removeBtn.style.display = 'block';
            removeBtn.addEventListener('click', function() {
                container.removeChild(newItem);
            });
            
            container.appendChild(newItem);
        });
        
        // Enable remove functionality for existing detail items
        document.querySelectorAll('.remove-detail').forEach(btn => {
            if (btn.style.display !== 'none') {
                btn.addEventListener('click', function() {
                    container.removeChild(this.closest('.detail-item'));
                });
            }
        });
    });
</script>
@endsection