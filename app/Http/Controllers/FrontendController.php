<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ProfilDesa;
use App\Models\Pesan;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function beranda() {
        $berita = Berita::latest()->take(3)->get();
        $profil = ProfilDesa::first();
        return view('frontend.beranda', compact('berita', 'profil'));
    }

    public function profil() {
        $profil = ProfilDesa::first();
        return view('frontend.profil', compact('profil'));
    }

    public function berita() {
        $berita = Berita::latest()->paginate(6);
        return view('frontend.berita', compact('berita'));
    }

    public function beritaDetail($slug) {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('frontend.berita-detail', compact('berita'));
    }

    public function galeri() {
        $galeri = Galeri::latest()->get();
        return view('frontend.galeri', compact('galeri'));
    }

    public function kontak() {
        return view('frontend.kontak');
    }

    public function potensi() {
    $umkm = \App\Models\Potensi::where('kategori', 'UMKM')->get();
    $wisata = \App\Models\Potensi::where('kategori', 'Wisata')->get();
    return view('frontend.potensi', compact('umkm', 'wisata'));
    }

    public function pesanKirim(Request $request) {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email',
            'pesan' => 'required',
        ]);
        Pesan::create($request->all());
        return response()->json(['success' => true]);
    }
}