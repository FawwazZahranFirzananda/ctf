@extends('layouts.master')
@section('title', 'Create New Competition')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Competitions @endslot
@slot('title') Create New Competition @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Create New Competition</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('competitions.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Basic Competition Information -->
                        <div class="mb-4">
                            
                            
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Competition Title</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Date Range -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" 
                                           id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                                    @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" 
                                           id="end_time" name="end_time" value="{{ old('end_time') }}" required>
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
                                        <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password (Optional)</label>
                                    <input type="text" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" value="{{ old('password') }}">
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
                                <!-- Dynamic details will be added here -->
                                <div class="detail-item card mb-3">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <span>Challenge #1</span>
                                        <button type="button" class="btn btn-sm btn-danger remove-detail" style="display: none;">Remove</button>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="details[0][title]" class="form-label">Title</label>
                                                <input type="text" class="form-control" name="details[0][title]" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="details[0][points]" class="form-label">Points</label>
                                                <input type="number" class="form-control" name="details[0][points]" min="0" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="details[0][description]" class="form-label">Description</label>
                                            <textarea class="form-control" name="details[0][description]" rows="2"></textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="details[0][flag]" class="form-label">Flag</label>
                                                <input type="text" class="form-control" name="details[0][flag]" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="details[0][order]" class="form-label">Order</label>
                                                <input type="number" class="form-control" name="details[0][order]" min="0" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="details[0][is_hidden]" id="details[0][is_hidden]">
                                                    <label class="form-check-label" for="details[0][is_hidden]">
                                                        Hidden Challenge
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="details[0][file_url]" class="form-label">File URL (Optional)</label>
                                                <input type="file" class="form-control" name="details[0][file_url]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="button" id="add-detail" class="btn btn-secondary mt-2">
                                <i class="mdi mdi-plus"></i> Add Another Challenge
                            </button>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Create Competition</button>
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
            title: 'Competition created successfully',
            text: '{{ session('success') }}',
        });
    @endif
    
    // Handle dynamic details fields
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('details-container');
        const addButton = document.getElementById('add-detail');
        let detailCount = 1;
        
        // Add new detail field
        addButton.addEventListener('click', function() {
            const template = document.querySelector('.detail-item');
            const newItem = template.cloneNode(true);
            detailCount++;
            
            // Update all names, IDs, and labels
            const inputs = newItem.querySelectorAll('[name]');
            inputs.forEach(input => {
                const name = input.getAttribute('name').replace('[0]', `[${detailCount - 1}]`);
                input.setAttribute('name', name);
                
                // Update IDs if they exist
                if (input.id) {
                    const id = input.id.replace('[0]', `[${detailCount - 1}]`);
                    input.setAttribute('id', id);
                }
            });
            
            // Update labels 'for' attributes
            const labels = newItem.querySelectorAll('label');
            labels.forEach(label => {
                if (label.getAttribute('for')) {
                    const forAttr = label.getAttribute('for').replace('[0]', `[${detailCount - 1}]`);
                    label.setAttribute('for', forAttr);
                }
            });
            
            // Update challenge number
            newItem.querySelector('.card-header span').textContent = `Challenge #${detailCount}`;
            
            // Show remove button and add functionality
            const removeBtn = newItem.querySelector('.remove-detail');
            removeBtn.style.display = 'block';
            removeBtn.addEventListener('click', function() {
                container.removeChild(newItem);
            });
            
            // Reset values
            const inputFields = newItem.querySelectorAll('input:not([type="checkbox"]), textarea');
            inputFields.forEach(field => {
                field.value = '';
            });
            
            const checkboxes = newItem.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            
            container.appendChild(newItem);
        });
        
        // Enable remove button for the first item if there are errors (meaning form was submitted with multiple items)
        if (@json($errors->any())) {
            const firstRemoveBtn = document.querySelector('.detail-item .remove-detail');
            if (firstRemoveBtn) {
                firstRemoveBtn.style.display = 'block';
                firstRemoveBtn.addEventListener('click', function() {
                    container.removeChild(this.closest('.detail-item'));
                });
            }
        }
    });
</script>
@endsection