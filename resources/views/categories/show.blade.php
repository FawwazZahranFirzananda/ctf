@extends('layouts.master')
@section('title', 'Detail Kategori')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Kategori @endslot
    @slot('title') Detail Kategori @endslot
@endcomponent

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Detail Informasi Kategori</h4>
                    <div class="mb-3">
                        <strong>Nama Kategori:</strong>
                        <p class="text-muted">{{ $category->category_name }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Deskripsi:</strong>
                        <p class="text-muted">{{ $category->description }}</p>
                    </div>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@endsection
