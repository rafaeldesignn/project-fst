<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fakultas Sains & Teknologi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .prodi-card .overlay {
            transition: all 0.4s ease-in-out;
            opacity: 0;
            transform: translateY(20px);
        }
        .prodi-card:hover .overlay {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-gray-50">

    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="h-16">
                <div class="h-10 w-[1px] bg-gray-300 hidden md:block"></div>
                <div class="hidden md:flex space-x-2">
                    <span class="text-[18px] leading-tight font-bold text-gray-500 uppercase">Fakultas Sains & Teknologi</span>
                </div>
            </div>
            
            <nav class="hidden lg:flex space-x-6 text-[#004a7c] font-bold uppercase text-[13px] items-center">
                <a href="#" class="hover:text-blue-500">Profil</a>
                <a href="#" class="hover:text-blue-500">Why Upitra?</a>
                <a href="#" class="hover:text-blue-500">Akademik</a>
                <a href="#" class="hover:text-blue-500">Kehidupan Kampus</a>
            </nav>
        </div>
    </header>

    <section class="relative h-[380px] overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url();">
            <div class="absolute inset-0 bg-[#004a7c]/50"></div>
        </div>
        <div class="relative container mx-auto h-full flex items-center px-10">
            <h1 class="text-white text-4xl md:text-5xl font-bold tracking-wide">
                Fakultas Sains & Teknologi
            </h1>
        </div>
    </section>

    <main class="container mx-auto px-6 py-16">
        <div class="flex flex-wrap lg:flex-nowrap gap-12 mb-10">
            <div class="w-full lg:w-5/12">
                <div class="mb-6">
                    <img src="{{ asset('dekan.jpg') }}" alt="Dosen" class="w-full rounded shadow-md">
                </div>
                <p class="text-sm text-gray-700 leading-relaxed text-justify mb-4">
                </p>
                <p class="text-[#004a7c] font-bold text-sm underline cursor-pointer">Drs. Dylmoon Hidayat, M.S., M.A., Ph.D</p>
                <p class="text-gray-800 font-bold text-sm">Dekan Fakultas Sains & Teknologi</p>
            </div>

            <div class="w-full lg:w-7/12">
                <div class="bg-[#004a7c] text-white p-10 md:p-14 h-full flex flex-col justify-center shadow-xl">
                    <h3 class="font-bold text-lg mb-4 text-justify">Fakultas Sains dan Teknologi Universitas Pignatelli Triputra (FST Upitra) merupakan fakultas baru yang didirikan pada proses alih bentuk atau penggabungan dari STIE Pignatelli Surakarta dan ABA Pignatelli Surakarta, berdasarkan SK Nomor 3884/E1/HK.03.00/2022 kedua perguruan tinggi tersebut telah berubah bentuk menjadi Universitas Pignatelli Triputra.
                    <br><br>
                    Program Studi yang ada di Fakultas Sains dan Teknologi Universitas Pignatelli Triputra adalah Program Studi Sistem Informasi (S1), Program Studi Informatika (S1) dan Program Studi Software Engineering (S1).</h3>
                    <p class="text-sm md:text-base leading-loose mb-8 opacity-90 text-justify">
                        Lulusan Fakultas Sains dan Teknologi Universitas Pignatelli Triputra diharapkan dapat berkarir sebagai Project Manager, Web Programmer, System Analyst, Software Tester, IT Trainer, Game/Multimedia Developer, IT Consultant, Perbankan, Technopreneur, Akademisi, dan Researcher.
                    </p>
                </div>
            </div>
        </div>

        <div class="w-full mb-12">
            <div onclick="toggleVisiMisi()" class="bg-[#0b4d6e] p-4 text-white flex justify-between items-center rounded-t-md shadow-lg cursor-pointer">
                <span class="font-bold text-sm tracking-widest uppercase">Visi Misi Fakultas</span>
                <i id="chevron-icon" class="fas fa-chevron-down transition-transform duration-300"></i>
            </div>
            <div id="visi-misi-content" class="hidden bg-white p-10 md:p-14 shadow-[0_20px_50px_rgba(0,0,0,0.15)] rounded-b-md border-x border-b border-gray-100">
                <div class="grid md:grid-cols-2 gap-12 text-gray-500">
                    <div>
                        <h3 class="text-[#004a7c] text-3xl font-bold mb-6">Visi</h3>
                        <p class="leading-relaxed text-justify">Fakultas yang unggul pada tingkat global dalam mengelola bidang ilmu komputer, berorientasi global, menjunjung tinggi nilai-nilai integritas dan bersemangat kebhinekaan untuk berkontribusi nyata bagi pembangunan masyarakat Indonesia yang semakin bermartabat.</p>
                    </div>
                    <div>
                        <h3 class="text-[#004a7c] text-3xl font-bold mb-6">Misi</h3>
                        <ul class="space-y-4">
                            <li class="flex gap-2"><span>1.</span> <p>Menyelenggarakan pendidikan transformatif dalam bidang sains dan teknologi untuk menghasilkan lulusan yang memiliki kedalaman spriritual, kemanusiaan, intelektual, profesionalitas, dan ramah lingkungan sesuai kebutuhan masyarakat dan industri.</p></li>
                            <li class="flex gap-2"><span>2.</span> <p>Menyelenggarakan penelitian di bidang sains dan teknologi yang kreatif, inovatif, dan relevan dengan kebutuhan masyarakat dan industri serta berdampak transformatif bagi masyarakat.</p></li>
                            <li class="flex gap-2"><span>3.</span> <p>Menyelenggarakan pengabdian pada masyarakat sebagai bentuk pemberdayaan sains dan teknologi yang memberikan kontribusi transformatif bagi masyarakat.</p></li>
                            <li class="flex gap-2"><span>4.</span> <p>Menjalin kerjasama dengan masyarakat, institusi, dan lembaga pemerintah maupun swasta untuk meningkatkan mutu kegiatan tri dharma peguruan tinggi.</p></li>
                            <li class="flex gap-2"><span>5.</span> <p>Menyelenggarakan dan mengembangkan tata Kelola fakultas modern, berkualitas dan kondusif untuk mewujudkan pendidikan sains dan teknologi yang transformatif.</p></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full mb-20">
            <h2 class="text-[#004a7c] font-extrabold text-xl uppercase border-b-4 border-orange-400 inline-block pb-1 mb-8">
                Program Studi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ url('/si') }}" class="prodi-card relative overflow-hidden h-72 rounded-sm shadow-md group block">
                    <img src="https://th.bing.com/th/id/OIP.uEXW8IFcFVzHhzoo_19ceAHaDf?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Sistem Informasi">
                    <div class="overlay absolute inset-0 bg-[#004a7c]/90 flex flex-col justify-center px-8 text-white">
                        <span class="text-xs uppercase mb-1">Program Studi</span>
                        <h4 class="text-2xl font-bold mb-4">Sistem Informasi</h4>
                        <div class="inline-flex items-center space-x-2 text-xs border border-white px-4 py-2 hover:bg-white hover:text-[#004a7c] w-fit transition-all">
                            <i class="far fa-play-circle"></i> <span>Baca lebih lanjut.</span>
                        </div>
                    </div>
                </a>

                <a href="{{ url('/software-engineering') }}" class="prodi-card relative overflow-hidden h-72 rounded-sm shadow-md group block">
                    <img src="https://tse3.mm.bing.net/th/id/OIP.ScEEUcg-ptfb07JdKYp7_AHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Software Engineering">
                    <div class="overlay absolute inset-0 bg-[#004a7c]/90 flex flex-col justify-center px-8 text-white">
                        <span class="text-xs uppercase mb-1">Program Studi</span>
                        <h4 class="text-2xl font-bold mb-4">Software Engineering</h4>
                        <div class="inline-flex items-center space-x-2 text-xs border border-white px-4 py-2 hover:bg-white hover:text-[#004a7c] w-fit transition-all">
                            <i class="far fa-play-circle"></i> <span>Baca lebih lanjut.</span>
                        </div>
                    </div>
                </a>

                <a href="{{ url('/informatika') }}" class="prodi-card relative overflow-hidden h-72 rounded-sm shadow-md group block">
                    <img src="https://tse2.mm.bing.net/th/id/OIP.Qc1_trG5q7SGmQ2ePjRJmQHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="Informatika">
                    <div class="overlay absolute inset-0 bg-[#004a7c]/90 flex flex-col justify-center px-8 text-white">
                        <span class="text-xs uppercase mb-1">Program Studi</span>
                        <h4 class="text-2xl font-bold mb-4">Informatika</h4>
                        <div class="inline-flex items-center space-x-2 text-xs border border-white px-4 py-2 hover:bg-white hover:text-[#004a7c] w-fit transition-all">
                            <i class="far fa-play-circle"></i> <span>Baca lebih lanjut.</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="w-full py-10">
            <h2 class="text-[#004a7c] font-bold text-3xl mb-6">Untuk Pendaftaran, datang dan kunjungi!</h2>
            <div class="text-gray-600 space-y-2 mb-8">
                <p>Kampus Upitra</p>
                <p>Jl. Duwet No. 1, Karangasem, Laweyan, Surakarta 57145</p>
                <p>Telp.0811-290-7500</p>
                <p>e-mail: <span class="font-bold">admission@upitra.ac.id</span></p>
            </div>
            <a href="#" class="bg-[#0091d5] text-white px-8 py-3 rounded font-bold inline-flex items-center gap-3 hover:bg-[#007bb5] transition-all">
                Pendaftaran <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </main>

    <footer class="bg-[#004a7c] text-white pt-16 pb-8">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-white/20 pb-12">
            <div>
                <img src="{{ asset('logo.png') }}" alt="Logo Upitra">
            </div>
            <div class="space-y-3 text-sm">
                <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-white/50"></span> Beranda</p>
                <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-white/50"></span> Visi Misi Fakultas</p>
                <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-white/50"></span> Program Studi</p>
                <p class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-white/50"></span> pendaftaran</p>
            </div>
            <div class="text-sm space-y-4">
                <h4 class="font-bold text-lg">Informasi Pendaftaran</h4>
                <p>Email: admission@upitra.ac.id</p>
            </div>
            <div class="text-sm space-y-4">
                <h4 class="font-bold text-lg uppercase">Universitas Pignatelli Triputra</h4>
                <p>Jl. Duwet No. 1, Karangasem, Laweyan, Surakarta 57145</p>
            </div>
        </div>
        <div class="container mx-auto px-6 mt-8 flex space-x-6 text-xl">
            <i class="fab fa-facebook-f cursor-pointer hover:text-orange-400"></i>
            <i class="fab fa-twitter cursor-pointer hover:text-orange-400"></i>
            <i class="fab fa-instagram cursor-pointer hover:text-orange-400"></i>
            <i class="fab fa-youtube cursor-pointer hover:text-orange-400"></i>
        </div>
    </footer>id

    <div class="fixed bottom-6 left-6 z-50">
        <div class="bg-[#004a7c] w-12 h-12 rounded-full flex items-center justify-center text-white shadow-lg cursor-pointer border-2 border-white">
            <i class="fas fa-wheelchair text-xl"></i>
        </div>
    </div>

    <script>
        function toggleVisiMisi() {
            const content = document.getElementById('visi-misi-content');
            const icon = document.getElementById('chevron-icon');
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
    </script>
</body>
</html>