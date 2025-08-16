@extends('layouts.master')
@section('title', 'Edit Learning')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Learning @endslot
@slot('title') Edit Learning @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Learning</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('learning.update', $learning->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nama Learning --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Learning</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $learning->name) }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Overview --}}
                        <div class="mb-3">
                            <label for="overview" class="form-label">Overview</label>
                            <textarea class="form-control @error('overview') is-invalid @enderror" 
                                      id="overview" name="overview" rows="3" required>{{ old('overview', $learning->overview) }}</textarea>
                            @error('overview')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image Upload --}}
                        <div class="mb-3">
                            <label for="file" class="form-label">Gambar Learning</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                id="file" name="file" accept="image/*">
                            @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maksimal 2MB, format: jpg, jpeg, png, gif</small>
                            <div class="mt-2">
                                @if($learning->file_url)
                                    <img id="imagePreview" src="{{ asset('storage/'.$learning->file_url) }}" alt="Current Image" style="max-width: 200px;">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image">
                                        <label class="form-check-label" for="remove_image">
                                            Hapus gambar saat disimpan
                                        </label>
                                    </div>
                                @else
                                    <img id="imagePreview" src="#" alt="Preview" style="max-width: 200px; display: none;">
                                @endif
                            </div>
                        </div>

                        {{-- Status Aktif --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="active" value="1" 
                                    {{ old('is_active', $learning->is_active) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="active">
                                    Aktif
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="inactive" value="0"
                                    {{ old('is_active', $learning->is_active) == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="inactive">
                                    Tidak Aktif
                                </label>
                            </div>
                            @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Learning Details --}}
                        <div class="mb-3">
                            <label class="form-label">Detail Learning</label>
                            <div id="detail-container">
                                @foreach($learning->learningDetails as $index => $detail)
                                <div class="detail-item mb-3 border p-3">
                                    <input type="hidden" name="existing_detail_ids[]" value="{{ $detail->id }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="detail_titles_{{ $index }}" class="form-label">Judul</label>
                                            <input type="text" class="form-control" 
                                                   name="detail_titles[]" id="detail_titles_{{ $index }}" 
                                                   value="{{ old('detail_titles.'.$index, $detail->title) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="detail_descriptions_{{ $index }}" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" 
                                                      name="detail_descriptions[]" id="detail_descriptions_{{ $index }}" 
                                                      rows="2" required>{{ old('detail_descriptions.'.$index, $detail->description) }}</textarea>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-detail" 
                                        {{ $loop->first && $loop->count == 1 ? 'style="display: none;"' : '' }}>
                                        Hapus
                                    </button>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" id="add-detail" class="btn btn-secondary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Detail
                            </button>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update Learning</button>
                            <a href="{{ route('learning.index') }}" class="btn btn-secondary">Batal</a>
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
            title: 'Learning berhasil diupdate',
            text: '{{ session('success') }}',
        });
    @endif

    // Menambahkan detail learning
    document.addEventListener('DOMContentLoaded', function() {
        let detailCount = {{ count($learning->learningDetails) }};
        
        document.getElementById('add-detail').addEventListener('click', function() {
            const container = document.getElementById('detail-container');
            const newItem = document.createElement('div');
            newItem.className = 'detail-item mb-3 border p-3';
            newItem.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <label for="detail_titles_${detailCount}" class="form-label">Judul</label>
                        <input type="text" class="form-control" 
                               name="detail_titles[]" id="detail_titles_${detailCount}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="detail_descriptions_${detailCount}" class="form-label">Deskripsi</label>
                        <textarea class="form-control" 
                                  name="detail_descriptions[]" id="detail_descriptions_${detailCount}" rows="2" required></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-detail">Hapus</button>
            `;
            
            container.appendChild(newItem);
            detailCount++;
            
            // Tampilkan tombol hapus untuk semua item
            document.querySelectorAll('.remove-detail').forEach(button => {
                button.style.display = 'block';
            });
        });
        
        // Event delegation untuk tombol hapus
        document.getElementById('detail-container').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-detail')) {
                const detailItem = e.target.closest('.detail-item');
                detailItem.remove();
                
                // Sembunyikan tombol hapus jika hanya tersisa 1 item
                const remainingItems = document.querySelectorAll('.detail-item');
                if (remainingItems.length === 1) {
                    document.querySelector('.remove-detail').style.display = 'none';
                }
            }
        });
    });
</script>

<script>
document.getElementById('file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    }
});

// Handle remove image checkbox
document.getElementById('remove_image')?.addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    if (this.checked) {
        preview.style.opacity = '0.5';
    } else {
        preview.style.opacity = '1';
    }
});
</script>
@endsection