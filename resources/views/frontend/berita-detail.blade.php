@extends('layouts.app')
@section('title', $berita->judul . ' - Desa Petang')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-newspaper me-2"></i>Detail Berita</h2>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4 p-md-5">
                <a href="{{ route('berita') }}" class="btn btn-outline-primary btn-sm mb-4" style="width:fit-content;">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Berita
                </a>

                <span class="badge-kategori mb-3" style="width:fit-content;">Berita Desa</span>

                <h2 class="fw-bold mb-3" style="color:#1e293b; line-height:1.4;">{{ $berita->judul }}</h2>

                <div class="d-flex align-items-center gap-3 mb-4 text-muted small">
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $berita->created_at->format('d M Y') }}</span>
                    <span><i class="bi bi-clock me-1"></i>{{ $berita->created_at->format('H:i') }} WITA</span>
                </div>

                @if($berita->gambar)
                    <img src="{{ asset('storage/'.$berita->gambar) }}"
                         class="img-fluid rounded-3 mb-4 w-100"
                         style="max-height:450px; object-fit:cover;" alt="{{ $berita->judul }}">
                @endif

                <div class="content text-muted" style="line-height:1.9; font-size:1.05rem;">
                    {!! $berita->isi !!}
                </div>

                <hr class="mt-5">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Bagikan berita ini:</span>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection