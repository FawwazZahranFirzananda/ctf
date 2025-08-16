@extends('layouts.master')
@section('title', 'Buat Learning Baru')

@section('content')
@component('components.breadcrumb')
@slot('li_1') Learning @endslot
@slot('title') Buat Learning Baru @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Buat Learning Baru</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('learning.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Nama Learning --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Learning</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Overview --}}
                        <div class="mb-3">
                            <label for="overview" class="form-label">Overview</label>
                            <textarea class="form-control @error('overview') is-invalid @enderror" 
                                      id="overview" name="overview" rows="3" required>{{ old('overview') }}</textarea>
                            @error('overview')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image Upload --}}
                        <div class="mb-3">
                            <label for="file" class="form-label">Gambar Learning</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                id="file" name="file" accept="image/*" required>
                            @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maksimal 2MB, format: jpg, jpeg, png, gif</small>
                            <div class="mt-2">
                                <img id="imagePreview" src="#" alt="Preview" style="max-width: 200px; display: none;">
                            </div>
                        </div>

                        {{-- Status Aktif --}}
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="active" value="1" checked>
                                <label class="form-check-label" for="active">
                                    Aktif
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="inactive" value="0">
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
                                <div class="detail-item mb-3 border p-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="detail_titles_0" class="form-label">Judul</label>
                                            <input type="text" class="form-control" 
                                                   name="detail_titles[]" id="detail_titles_0" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="detail_descriptions_0" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" 
                                                      name="detail_descriptions[]" id="detail_descriptions_0" rows="2" required></textarea>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-detail" style="display: none;">Hapus</button>
                                </div>
                            </div>
                            <button type="button" id="add-detail" class="btn btn-secondary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Detail
                            </button>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Simpan Learning</button>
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
            title: 'Learning berhasil dibuat',
            text: '{{ session('success') }}',
        });
    @endif

    // Menambahkan detail learning
    document.addEventListener('DOMContentLoaded', function() {
        let detailCount = 1;
        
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
            
            // Tampilkan tombol hapus untuk semua item kecuali yang pertama
            const removeButtons = document.querySelectorAll('.remove-detail');
            if (removeButtons.length > 1) {
                removeButtons.forEach(button => button.style.display = 'block');
            }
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
    } else {
        preview.style.display = 'none';
        preview.src = '#';
    }
});
</script>
@endsection