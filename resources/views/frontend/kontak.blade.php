@extends('layouts.app')
@section('title', 'Kontak - Desa Petang')

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <h2><i class="bi bi-envelope me-2"></i>Kontak Desa Petang</h2>
        <nav aria-label="breadcrumb">
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card p-4">
                <h5 class="fw-bold mb-4" style="color:#1a56db;">
                    <i class="bi bi-send me-2"></i>Kirim Pesan
                </h5>

                @if(session('success'))
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-500 small">Nama Lengkap</label>
                    <input type="text" id="nama" class="form-control rounded-3"
                           placeholder="Masukkan nama lengkap">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-500 small">Email</label>
                    <input type="email" id="email" class="form-control rounded-3"
                           placeholder="email@contoh.com">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-500 small">Pesan</label>
                    <textarea id="pesan" class="form-control rounded-3" rows="5"
                              placeholder="Tulis pesan anda..."></textarea>
                </div>
                <button type="button" onclick="kirimPesan()"
                        class="btn btn-primary w-100 py-2">
                    <i class="bi bi-send me-2"></i>Kirim Pesan
                </button>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-4 mb-4">
                <h5 class="fw-bold mb-4" style="color:#1a56db;">
                    <i class="bi bi-info-circle me-2"></i>Informasi Kontak
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-start gap-3">
                        <div style="background:#e8f0fe; width:40px; height:40px; border-radius:10px;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-geo-alt-fill text-primary"></i>
                        </div>
                        <div>
                            <p class="fw-500 mb-0 small">Alamat</p>
                            <p class="text-muted small mb-0">Jl. Raya Petang, Kec. Petang, Kab. Badung, Bali</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start gap-3">
                        <div style="background:#e8f0fe; width:40px; height:40px; border-radius:10px;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-telephone-fill text-primary"></i>
                        </div>
                        <div>
                            <p class="fw-500 mb-0 small">Telepon</p>
                            <p class="text-muted small mb-0">(0361) 123456</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start gap-3">
                        <div style="background:#e8f0fe; width:40px; height:40px; border-radius:10px;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-envelope-fill text-primary"></i>
                        </div>
                        <div>
                            <p class="fw-500 mb-0 small">Email</p>
                            <p class="text-muted small mb-0">desapetang@gmail.com</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <div style="background:#e8f0fe; width:40px; height:40px; border-radius:10px;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-clock-fill text-primary"></i>
                        </div>
                        <div>
                            <p class="fw-500 mb-0 small">Jam Operasional</p>
                            <p class="text-muted small mb-0">Senin - Jumat: 08.00 - 16.00 WITA</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="card p-4" style="background: linear-gradient(135deg, #1e429f, #1a56db); color:white;">
                <h6 class="fw-bold mb-3">📢 Pengumuman</h6>
                <p class="small mb-0" style="opacity:0.9;">
                    Untuk keperluan administrasi dan surat menyurat, harap datang langsung ke kantor desa pada jam operasional.
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function kirimPesan() {
    const nama = document.getElementById('nama').value;
    const email = document.getElementById('email').value;
    const pesan = document.getElementById('pesan').value;

    if (!nama || !email || !pesan) {
        alert('Semua field harus diisi!');
        return;
    }

    fetch('{{ route("kontak.kirim") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ nama, email, pesan })
    })
    .then(res => res.json())
    .then(data => {
        alert('Pesan berhasil dikirim!');
        document.getElementById('nama').value = '';
        document.getElementById('email').value = '';
        document.getElementById('pesan').value = '';
    })
    .catch(() => alert('Gagal mengirim pesan.'));
}
</script>
@endpush

@endsection