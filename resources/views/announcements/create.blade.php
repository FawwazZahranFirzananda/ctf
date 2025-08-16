@extends('layouts.master')
@section('title', 'Buat Announcement Baru')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Announcement @endslot
@slot('title') Buat Announcement Baru @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Buat Announcement Baru</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('announcements.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Announcement</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Isi Konten</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" name="content" rows="5" required>{{ old('content') }}</textarea>
                            @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="is_pinned" name="is_pinned" 
                                   value="1" {{ old('is_pinned') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_pinned">Pin Announcement ini?</label>
                            <small class="text-muted d-block">(Announcement yang dipin akan muncul di bagian atas)</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Simpan Announcement</button>
                            <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Batal</a>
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
            title: 'Announcement berhasil dibuat',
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