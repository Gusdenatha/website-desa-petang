@extends('layouts.app')
@section('title', 'Potensi Desa - Desa Petang')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-shop me-2"></i>Potensi Desa Petang</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 mt-2">
                <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Potensi Desa</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">

    {{-- WISATA --}}
    <div class="mb-5">
        <div class="d-flex align-items-center mb-4">
            <div style="background:#e8f0fe; width:45px; height:45px; border-radius:10px;
                        display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                🏝️
            </div>
            <h3 class="fw-bold ms-3 mb-0" style="color:#1a56db;">Wisata Desa</h3>
        </div>

        <div class="row g-4">
            @forelse($wisata as $w)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($w->gambar)
                        <img src="{{ asset('storage/'.$w->gambar) }}"
                             class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $w->nama }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:200px; background: linear-gradient(135deg, #1a56db20, #1a56db10);">
                            <i class="bi bi-image text-primary" style="font-size:3rem; opacity:0.4;"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Wisata</span>
                        <h5 class="fw-bold">{{ $w->nama }}</h5>
                        <p class="text-muted small">{{ Str::limit($w->deskripsi, 100) }}</p>
                        @if($w->alamat)
                        <p class="text-muted small mb-1">
                            <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $w->alamat }}
                        </p>
                        @endif
                        @if($w->kontak)
                        <p class="text-muted small mb-0">
                            <i class="bi bi-telephone-fill text-primary me-1"></i>{{ $w->kontak }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">
                <i class="bi bi-image" style="font-size:3rem; opacity:0.3;"></i>
                <p class="mt-3">Belum ada data wisata tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- UMKM --}}
    <div>
        <div class="d-flex align-items-center mb-4">
            <div style="background:#e8f0fe; width:45px; height:45px; border-radius:10px;
                        display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                🏪
            </div>
            <h3 class="fw-bold ms-3 mb-0" style="color:#1a56db;">UMKM Desa</h3>
        </div>

        <div class="row g-4">
            @forelse($umkm as $u)
            <div class="col-md-4">
                <div class="card h-100">
                    @if($u->gambar)
                        <img src="{{ asset('storage/'.$u->gambar) }}"
                             class="card-img-top" style="height:200px; object-fit:cover;" alt="{{ $u->nama }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:200px; background: linear-gradient(135deg, #f59e0b20, #f59e0b10);">
                            <i class="bi bi-shop text-warning" style="font-size:3rem; opacity:0.4;"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">UMKM</span>
                        <h5 class="fw-bold">{{ $u->nama }}</h5>
                        <p class="text-muted small">{{ Str::limit($u->deskripsi, 100) }}</p>
                        @if($u->alamat)
                        <p class="text-muted small mb-1">
                            <i class="bi bi-geo-alt-fill text-warning me-1"></i>{{ $u->alamat }}
                        </p>
                        @endif
                        @if($u->kontak)
                        <p class="text-muted small mb-0">
                            <i class="bi bi-telephone-fill text-warning me-1"></i>{{ $u->kontak }}
                        </p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">
                <i class="bi bi-shop" style="font-size:3rem; opacity:0.3;"></i>
                <p class="mt-3">Belum ada data UMKM tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

@endsection