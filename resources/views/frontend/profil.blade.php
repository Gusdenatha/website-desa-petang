@extends('layouts.app')
@section('title', 'Profil - Desa Petang')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-info-circle me-2"></i>Profil Desa Petang</h2>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <div class="d-flex align-items-center mb-3">
                    <div style="background:#e8f0fe; width:45px; height:45px; border-radius:10px;
                                display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                        📖
                    </div>
                    <h4 class="fw-bold ms-3 mb-0" style="color:#1a56db;">Sejarah Desa</h4>
                </div>
                <p class="text-muted mb-0">{{ $profil->sejarah ?? 'Desa Petang adalah salah satu desa yang terletak di Kecamatan Petang, Kabupaten Badung, Provinsi Bali. Desa ini dikenal dengan keindahan alam dan budayanya yang kental.' }}</p>
            </div>

            <div class="card p-4 mb-4">
                <div class="d-flex align-items-center mb-3">
                    <div style="background:#e8f0fe; width:45px; height:45px; border-radius:10px;
                                display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                        🎯
                    </div>
                    <h4 class="fw-bold ms-3 mb-0" style="color:#1a56db;">Visi</h4>
                </div>
                <p class="text-muted mb-0">{{ $profil->visi ?? 'Terwujudnya Desa Petang yang maju, mandiri, dan sejahtera berlandaskan budaya dan kearifan lokal.' }}</p>
            </div>

            <div class="card p-4">
                <div class="d-flex align-items-center mb-3">
                    <div style="background:#e8f0fe; width:45px; height:45px; border-radius:10px;
                                display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
                        📌
                    </div>
                    <h4 class="fw-bold ms-3 mb-0" style="color:#1a56db;">Misi</h4>
                </div>
                <p class="text-muted mb-0">{{ $profil->misi ?? 'Meningkatkan kualitas pelayanan publik, mengembangkan potensi desa, dan memperkuat nilai-nilai budaya lokal.' }}</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-3" style="color:#1a56db;">📍 Informasi Kontak</h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-start gap-2">
                        <i class="bi bi-geo-alt-fill text-primary mt-1"></i>
                        <span class="text-muted small">{{ $profil->alamat ?? 'Jl. Raya Petang, Kec. Petang, Kab. Badung, Bali' }}</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-primary"></i>
                        <span class="text-muted small">{{ $profil->telepon ?? '(0361) 123456' }}</span>
                    </li>
                    <li class="mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-envelope-fill text-primary"></i>
                        <span class="text-muted small">{{ $profil->email ?? 'desapetang@gmail.com' }}</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-clock-fill text-primary"></i>
                        <span class="text-muted small">Senin - Jumat: 08.00 - 16.00 WITA</span>
                    </li>
                </ul>
            </div>

            <div class="card p-4" style="background: linear-gradient(135deg, #1e429f, #1a56db); color:white;">
                <h5 class="fw-bold mb-3">📊 Data Singkat</h5>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="small opacity-75">Penduduk</span>
                        <span class="fw-bold small">5.230 jiwa</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="small opacity-75">KK</span>
                        <span class="fw-bold small">1.420 KK</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="small opacity-75">Luas</span>
                        <span class="fw-bold small">42 km²</span>
                    </li>
                    <li class="d-flex justify-content-between">
                        <span class="small opacity-75">Banjar</span>
                        <span class="fw-bold small">3 Banjar</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection