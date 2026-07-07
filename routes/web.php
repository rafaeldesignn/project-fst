<?php

use Illuminate\Support\Facades\Route;
use App\Models\News;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama (Landing Page Fakultas)
Route::get('/', function () {
    return view('home');
});

// Halaman Detail Program Studi Software Engineering (SUDAH DIPERBAIKI)
Route::get('/software-engineering', function () {
    // Mengambil 3 berita terbaru dari database untuk ditampilkan di halaman SE
    $beritaProdi = News::latest()->take(3)->get();
    
    // Mengirim data berita tersebut ke file view prodi/se.blade.php
    return view('prodi.se', compact('beritaProdi'));
});

// Halaman Detail Program Studi Informatika (Opsional/Persiapan)
Route::get('/informatika', function () {
    // Diperbaiki agar tidak error jika halaman Informatika juga butuh data berita
    $beritaProdi = News::latest()->take(3)->get();
    return view('prodi.informatika', compact('beritaProdi'));
});

// Halaman Detail Program Studi Sistem Informasi (SUDAH DIPERBAIKI)
Route::get('/si', function () {
    // Mengambil 3 berita terbaru dari database untuk ditampilkan di halaman SI
    $beritaProdi = News::latest()->take(3)->get();

    // Mengirim data berita tersebut ke file view prodi/si.blade.php
    return view('prodi.si', compact('beritaProdi'));
});


// ==========================================
// KUMPULAN ROUTE CRUD BERITA
// ==========================================

// 1. URL TAMPILAN UTAMA BERITA FST
Route::get('/berita', function () {
    $semuaBerita = News::latest()->get();
    return view('berita-index', compact('semuaBerita'));
});

// 2. URL HALAMAN FORM TAMBAH BERITA
Route::get('/berita/tambah', function () {
    return view('berita-tambah');
});

// 3. PROSES SIMPAN DATA KE DATABASE (VERSI LENGKAP DENGAN UPLOAD GAMBAR)
Route::post('/berita/simpan', function (Request $request) {
    // Validasi input data
    $request->validate([
        'title' => 'required',
        'content' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Maksimal 2MB
    ]);

    $imageName = null;

    // Cek apakah user mengunggah berkas gambar
    if ($request->hasFile('image')) {
        $imageFile = $request->file('image');
        // Membuat nama file unik, contoh: 1717900000.jpg
        $imageName = time() . '.' . $imageFile->getClientOriginalExtension();
        // Memindahkan file ke direktori public/images/news
        $imageFile->move(public_path('images/news'), $imageName);
    }

    // Simpan ke database
    News::create([
        'title' => $request->title,
        'content' => $request->content,
        'image' => $imageName // Menyimpan nama file gambar
    ]);

    return redirect('/berita'); // Jika sukses, balik ke halaman /berita
});

// 4. PROSES HAPUS BERITA
Route::delete('/berita/hapus/{id}', function ($id) {
    News::findOrFail($id)->delete();
    return redirect('/berita');
});