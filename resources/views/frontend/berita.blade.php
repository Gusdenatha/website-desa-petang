@extends('layouts.app')
@section('title', 'Berita - Desa Petang')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-newspaper me-2"></i>Berita Desa Petang</h2>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        @forelse($berita as $b)
        <div class="col-md-4">
            <div class="card berita-card h-100">
                @if($b->gambar)
                    <img src="{{ asset('storage/'.$b->gambar) }}"
                         class="card-img-top" alt="{{ $b->judul }}">
                @else
                    <div class="d-flex align-items-center justify-content-center"
                         style="height:200px; background: linear-gradient(135deg, #1a56db20, #1a56db10);">
                        <i class="bi bi-newspaper text-primary" style="font-size:3rem; opacity:0.4;"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge-kategori mb-2" style="width:fit-content;">Berita Desa</span>
                    <h5 class="card-title">{{ $b->judul }}</h5>
                    <p class="text-muted small flex-grow-1">
                        {{ Str::limit(strip_tags($b->isi), 100) }}
                    </p>
                    <a href="{{ route('berita.detail', $b->slug) }}"
                       class="btn btn-primary btn-sm mt-2">
                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-footer bg-white border-0 text-muted small pb-3">
                    <i class="bi bi-calendar3 me-1"></i>{{ $b->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-newspaper" style="font-size:3rem; opacity:0.3;"></i>
            <p class="mt-3">Belum ada berita tersedia.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $berita->links() }}
    </div>
</div>

@endsection