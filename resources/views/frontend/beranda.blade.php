@extends('layouts.app')
@section('title', 'Beranda - Desa Petang')

@section('content')

{{-- HERO --}}
{{-- HERO --}}
<section class="hero d-flex align-items-center" style="min-height:90vh;">
    <div class="container text-center py-5">
        <div class="hero-badge">🌿 Kabupaten Badung, Bali</div>
        <h1 class="mt-3" style="color:white;">Selamat Datang di</h1>
        <h2 style="color:white;">Desa Petang</h2>
        <p class="mt-3 mb-4" style="color:white;">Desa yang asri, damai, dan penuh potensi di jantung Pulau Bali</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('profil') }}" class="btn btn-primary btn-lg px-4">
                <i class="bi bi-info-circle me-2"></i>Profil Desa
            </a>
            <a href="{{ route('berita') }}" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-newspaper me-2"></i>Lihat Berita
            </a>
        </div>
    </div>
</section>

{{-- STATISTIK --}}
<section class="py-5" style="margin-top: 20px; position: relative; z-index: 10;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="card stat-card">
                    <div class="icon"><i class="bi bi-people-fill"></i></div>
                    <h3>5.230</h3>
                    <p class="text-muted small mb-0">Jumlah Penduduk</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card stat-card">
                    <div class="icon"><i class="bi bi-house-fill"></i></div>
                    <h3>1.420</h3>
                    <p class="text-muted small mb-0">Kepala Keluarga</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card stat-card">
                    <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <h3>42 km²</h3>
                    <p class="text-muted small mb-0">Luas Wilayah</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card stat-card">
                    <div class="icon"><i class="bi bi-building"></i></div>
                    <h3>3</h3>
                    <p class="text-muted small mb-0">Banjar/Dusun</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BERITA TERBARU --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center">Berita Terbaru</h2>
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
        <div class="text-center mt-5">
            <a href="{{ route('berita') }}" class="btn btn-outline-primary px-4">
                Lihat Semua Berita <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- TENTANG DESA --}}
<section class="py-5" style="background: linear-gradient(135deg, #1e429f, #1a56db);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Tentang Desa Petang</h2>
        <p class="mb-4" style="opacity:0.9; max-width:600px; margin: 0 auto 30px;">
            Desa Petang adalah desa yang kaya akan budaya dan alam yang indah di Kabupaten Badung, Bali.
            Kami berkomitmen untuk terus berkembang demi kesejahteraan seluruh warga desa.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('profil') }}" class="btn btn-light px-4 fw-500">
                <i class="bi bi-info-circle me-2"></i>Selengkapnya
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline-light px-4">
                <i class="bi bi-envelope me-2"></i>Hubungi Kami
            </a>
        </div>
    </div>
</section>

@endsection