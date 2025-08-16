@extends('layouts.master')
@section('title', 'Edit Kategori')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Kategori @endslot
@slot('title') Edit Kategori @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Kategori</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- category_name --}}
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control @error('category_name') is-invalid @enderror" 
                                   id="category_name" name="category_name" value="{{ old('category_name', $category->category_name) }}" required>
                            @error('category_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="5">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update Kategori</button>
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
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
            title: 'Kategori berhasil diperbarui',
            text: '{{ session('success') }}',
        });
    @endif
    
    // Inisialisasi text editor (opsional)
    document.addEventListener('DOMContentLoaded', function() {
        // Jika ingin menggunakan text editor rich text
        // ClassicEditor.create(document.querySelector('#content'))
        //     .catch(error => {
        //         console.error(error);
        //     });
    });
</script>
@endsection