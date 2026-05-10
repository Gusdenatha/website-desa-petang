@extends('layouts.app')
@section('title', 'Galeri - Desa Petang')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-images me-2"></i>Galeri Desa Petang</h2>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        @forelse($galeri as $g)
        <div class="col-md-4 col-6">
            <div class="card overflow-hidden">
                <div style="overflow:hidden; height:220px;">
                    <img src="{{ asset('storage/'.$g->foto) }}"
                         class="img-fluid w-100 h-100"
                         style="object-fit:cover; transition:transform 0.4s;"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         alt="{{ $g->judul }}">
                </div>
                <div class="card-body py-3 text-center">
                    <p class="mb-0 fw-500 text-muted small">{{ $g->judul }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-images" style="font-size:3rem; opacity:0.3;"></i>
            <p class="mt-3">Belum ada foto tersedia.</p>
        </div>
        @endforelse
    </div>
</div>

@endsection