<!DOCTYPE html>
<html lang="id">
<head>
    <title>FST Upitra - Manage Berita</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-3xl font-bold text-[#004a7c] mb-6">Pusat Berita FST Upitra</h1>
        
        <a href="/berita/tambah" class="bg-blue-800 text-white px-4 py-2 rounded shadow hover:bg-blue-900 inline-block mb-6 font-semibold">
            + Tambah Berita Baru
        </a>

        <div class="space-y-4">
            @foreach($semuaBerita as $berita)
                <div class="border-b pb-4 flex justify-between items-start">
                    <div class="max-w-2xl">
                        <h2 class="text-xl font-bold text-gray-800">{{ $berita->title }}</h2>
                        <p class="text-gray-600 mt-2 text-sm">{{ $berita->content }}</p>
                    </div>
                    
                    <form action="/berita/hapus/{{ $berita->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                            Hapus
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
        
</a>
    </div>
</body>
</html>