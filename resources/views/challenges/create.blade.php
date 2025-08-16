@extends('layouts.master')
@section('title', 'Buat Challenge Baru')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Challenges @endslot
@slot('title') Buat Challenge Baru @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Buat Challenge Baru</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('challenges.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Category --}}
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-control @error('category_id') is-invalid @enderror" 
                                    id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        {{-- Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Challenge</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Points --}}
                        <div class="mb-3">
                            <label for="points" class="form-label">Poin</label>
                            <input type="number" class="form-control @error('points') is-invalid @enderror" 
                                   id="points" name="points" value="{{ old('points') }}" min="0" required>
                            @error('points')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Flag --}}
                        <div class="mb-3">
                            <label for="flag" class="form-label">Flag</label>
                            <input type="text" class="form-control @error('flag') is-invalid @enderror" 
                                   id="flag" name="flag" value="{{ old('flag') }}" required>
                            @error('flag')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Difficulty --}}
                        <div class="mb-3">
                            <label for="difficulty" class="form-label">Tingkat Kesulitan</label>
                            <select class="form-control @error('difficulty') is-invalid @enderror" 
                                    id="difficulty" name="difficulty" required>
                                <option value="">Pilih Tingkat Kesulitan</option>
                                <option value="easy" {{ old('difficulty') == 'easy' ? 'selected' : '' }}>Mudah</option>
                                <option value="medium" {{ old('difficulty') == 'medium' ? 'selected' : '' }}>Menengah</option>
                                <option value="hard" {{ old('difficulty') == 'hard' ? 'selected' : '' }}>Sulit</option>
                            </select>
                            @error('difficulty')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- <div class="mb-3">
                            <label for="tags" class="form-label">Tags</label>
                            <select class="form-control select2-multiple @error('tags') is-invalid @enderror" 
                                    id="tags" name="tags[]" multiple>
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id }}">{{ $tag->tags_name }}</option>
                                @endforeach
                            </select>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        {{-- file_url upload file --}}
                        {{-- Upload File --}}
                        <div class="mb-3">
                            <label for="file_url" class="form-label">Upload File</label>
                            <input type="file" class="form-control @error('file_url') is-invalid @enderror" 
                                id="file_url" name="file_url">
                            @error('file_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Progress Bar -->




                       

                        {{-- Is Hidden --}}
{{-- Is Hidden --}}
                        <div class="mb-3 form-check">
                            <input type="hidden" name="is_hidden" value="0"> <!-- Nilai default -->
                            <input type="checkbox" class="form-check-input" id="is_hidden" name="is_hidden" 
                                value="1" {{ old('is_hidden') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_hidden">Sembunyikan Challenge</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Simpan Challenge</button>
                            <a href="{{ route('challenges.index') }}" class="btn btn-secondary">Batal</a>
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
            title: 'Challenge berhasil dibuat',
            text: '{{ session('success') }}',
        });
    @endif
    
    // Jika ingin menggunakan text editor untuk description
    document.addEventListener('DOMContentLoaded', function() {
        // ClassicEditor.create(document.querySelector('#description'))
        //     .catch(error => {
        //         console.error(error);
        //     });
    });

    // Toggle hint fields visibility
    document.getElementById('add_hint_toggle').addEventListener('change', function() {
        const hintFields = document.getElementById('hint_fields');
        hintFields.style.display = this.checked ? 'block' : 'none';
        
        // Make hints field required if checked
        document.getElementById('hints').required = this.checked;
    });

    // Initialize required state based on initial checkbox state
    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('add_hint_toggle');
        document.getElementById('hints').required = checkbox.checked;
    });

    $(document).ready(function() {
    $('.select2-multiple').select2({
        placeholder: "Select tags",
        allowClear: true
    });
});
</script>
@endsection