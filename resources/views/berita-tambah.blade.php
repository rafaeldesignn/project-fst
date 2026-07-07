<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Berita FST</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold text-[#004a7c] mb-4">Input Berita Baru</h1>

        <form action="/berita/simpan" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-1">Judul Berita</label>
        <input type="text" name="title" class="w-full border p-2 rounded focus:outline-blue-500" required>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-1">Gambar Berita</label>
        <input type="file" name="image" accept="image/*" class="w-full border p-2 rounded bg-white focus:outline-blue-500">
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 font-semibold mb-1">Isi Berita</label>
        <textarea name="content" rows="5" class="w-full border p-2 rounded focus:outline-blue-500" required></textarea>
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded font-semibold w-full hover:bg-green-700 shadow">
        Simpan & Publikasikan
    </button>
</form>