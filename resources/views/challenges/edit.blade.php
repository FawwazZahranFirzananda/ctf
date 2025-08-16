@extends('layouts.master')
@section('title', 'Edit Challenge')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Challenges @endslot
@slot('title') Edit Challenge @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Challenge: {{ $challenge->title }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('challenges.update', $challenge->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Category --}}
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-control @error('category_id') is-invalid @enderror" 
                                    id="category_id" name="category_id" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('category_id', $challenge->category_id) == $category->id ? 'selected' : '' }}>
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
                                   id="title" name="title" value="{{ old('title', $challenge->title) }}" required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="5" required>{{ old('description', $challenge->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Points --}}
                        <div class="mb-3">
                            <label for="points" class="form-label">Poin</label>
                            <input type="number" class="form-control @error('points') is-invalid @enderror" 
                                   id="points" name="points" value="{{ old('points', $challenge->points) }}" min="0" required>
                            @error('points')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Flag --}}
                        <div class="mb-3">
                            <label for="flag" class="form-label">Flag</label>
                            <input type="text" class="form-control @error('flag') is-invalid @enderror" 
                                   id="flag" name="flag" value="{{ old('flag', $challenge->flag) }}" required>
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
                                <option value="easy" {{ old('difficulty', $challenge->difficulty) == 'easy' ? 'selected' : '' }}>Mudah</option>
                                <option value="medium" {{ old('difficulty', $challenge->difficulty) == 'medium' ? 'selected' : '' }}>Menengah</option>
                                <option value="hard" {{ old('difficulty', $challenge->difficulty) == 'hard' ? 'selected' : '' }}>Sulit</option>
                            </select>
                            @error('difficulty')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- file_url upload_file --}}
                        <div class="mb-3">
                            <label for="file_url" class="form-label">Upload File (opsional)</label>
                            <input type="file" class="form-control @error('file_url') is-invalid @enderror" 
                                id="file_url" name="file_url">
                            @error('file_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($challenge->file_url)
                                <small class="form-text text-muted mt-2">
                                    File saat ini: 
                                    <a href="{{ asset('storage/' . $challenge->file_url) }}" target="_blank">
                                        {{ basename($challenge->file_url) }}
                                    </a>
                                </small>
                            @endif
                        </div>




                        {{-- Is Hidden --}}
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_hidden" name="is_hidden" 
                                   value="1" {{ old('is_hidden', $challenge->is_hidden) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_hidden">Sembunyikan Challenge</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update Challenge</button>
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
            title: 'Challenge berhasil diperbarui',
            text: '{{ session('success') }}',
        });
    @endif
    

</script>
@endsection