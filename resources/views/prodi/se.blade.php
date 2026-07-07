<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Engineering - FST Upitra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; scroll-behavior: smooth; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.5s ease; }
        .main-section { animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .hidden { display: none; }
    </style>
</head>
<body class="bg-white">

    <section class="relative h-[450px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2015" class="w-full h-full object-cover" alt="Hero SE">
            <div class="absolute inset-0 bg-gradient-to-r from-[#004a7c]/90 to-transparent"></div>
        </div>
        <div class="container mx-auto px-10 relative z-10 text-white">
            <h1 class="text-6xl font-extrabold tracking-tight mb-4 text-white">Software <br>Engineering</h1>
        </div>
    </section>

    <div class="container mx-auto px-4 -mt-10 relative z-50">
        <div class="bg-white rounded-full shadow-xl border border-gray-100 py-4 px-10 flex justify-center space-x-8 text-[11px] font-bold uppercase tracking-widest text-gray-500 overflow-x-auto whitespace-nowrap">
            <a href="javascript:void(0)" onclick="switchMainTab('profil', this)" class="nav-link text-[#004a7c] border-b-2 border-[#004a7c] pb-1">Profil</a>
            <a href="javascript:void(0)" onclick="switchMainTab('kemahasiswaan', this)" class="nav-link hover:text-[#004a7c] transition">Kemahasiswaan</a>
            <a href="javascript:void(0)" onclick="switchMainTab('akademik', this)" class="nav-link hover:text-[#004a7c] transition">Akademik</a>
            <a href="javascript:void(0)" onclick="switchMainTab('non-akademik', this)" class="nav-link hover:text-[#004a7c] transition">Non Akademik</a>
            <a href="javascript:void(0)" onclick="switchMainTab('penelitian', this)" class="nav-link hover:text-[#004a7c] transition">Penelitian</a>
            <a href="javascript:void(0)" onclick="switchMainTab('sertifikasi', this)" class="nav-link hover:text-[#004a7c] transition">Training & Sertifikasi</a>
        </div>
    </div>

    <div id="main-container">
        
        <section id="profil" class="main-section">
            <main class="container mx-auto px-6 py-20">
                
                <div class="flex max-w-4xl mx-auto mb-16 shadow-sm">
                    <button id="btn-deskripsi" onclick="openTab('deskripsi')" class="w-1/2 bg-[#004a7c] text-white py-5 font-bold uppercase text-xl tracking-tighter rounded-l-sm transition-all">
                        Deskripsi
                    </button>
                    <button id="btn-info" onclick="openTab('info')" class="w-1/2 bg-gray-50 text-[#004a7c] py-5 font-bold uppercase text-lg tracking-tight transition-all">
                        Info Lengkap
                    </button>
                </div>

                <div id="deskripsi" class="tab-content active">
                    <div class="grid md:grid-cols-2 gap-12 items-center mb-24">
                        <div class="px-4">
                            <h2 class="text-4xl font-bold text-[#004a7c] mb-8 uppercase">Apa itu <span class="text-blue-500 italic">Software Engineering?</span></h2>
                            <div class="text-gray-600 leading-relaxed text-justify text-lg mb-6">
                                <p>Program Studi Software Engineering (Rekayasa Perangkat Lunak) di Upitra berfokus pada siklus pengembangan perangkat lunak berskala besar. Kami mendidik mahasiswa teknik analisis, perancangan, arsitektur, implementasi, pengujian, serta pemeliharaan sistem perangkat lunak yang andal, efisien, aman, dan adaptif terhadap perkembangan teknologi global.</p>
                                <div id="read-more-text" class="hidden mt-4">
                                    <p>Kurikulum kami mencakup metode pengembangan tangkas (Agile/Scrum), DevSecOps, komputasi awan, arsitektur microservices, pengembangan aplikasi mobile terintegrasi, hingga penerapan jaminan kualitas perangkat lunak (Software Quality Assurance) berstandar internasional.</p>
                                </div>
                            </div>
                            <button onclick="toggleReadMore(this)" class="text-blue-600 font-bold border-b-2 border-blue-600 pb-1 hover:text-blue-800 transition uppercase text-sm tracking-widest">Read More</button>
                        </div>
                        <div>
                            <img src="https://images.unsplash.com/photo-1542831371-29b0f74f9713?q=80&w=800" class="w-full rounded-sm shadow-lg" alt="SE Image">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-12 items-center mb-24">
                        <div class="order-2 md:order-1">
                            <img src="https://images.unsplash.com/photo-1605379399642-870262d3d051?q=80&w=800" class="w-full rounded-sm shadow-lg" alt="Software Engineering Coding">
                        </div>
                        <div class="order-1 md:order-2 px-4">
                            <h2 class="text-4xl font-bold text-[#004a7c] mb-8 uppercase">Kenapa harus pilih SE Upitra?</h2>
                            <div class="text-gray-600 leading-relaxed text-justify text-lg mb-6">
                                <p>Lulusan SE Upitra dirancang untuk menguasai keterampilan pemrograman tingkat lanjut, pola desain arsitektur modern, dan manajemen proyek kolaboratif. Kami memastikan Anda siap terjun ke industri teknologi global sebagai Software Engineer yang kompeten, kreatif, serta mampu merancang solusi digital interaktif yang kompleks.</p>
                                <div id="read-more-2" class="hidden mt-4">
                                    <p>Didukung oleh jejaring kemitraan yang luas dengan korporasi teknologi terkemuka, inkubator bisnis, dan digital agency nasional maupun global, mahasiswa mendapatkan kesempatan magang intensif guna menangani proyek perangkat lunak skala produksi secara nyata.</p>
                                </div>
                            </div>
                            <button onclick="toggleReadMore(this, 'read-more-2')" class="text-blue-600 font-bold border-b-2 border-blue-600 pb-1 hover:text-blue-800 transition uppercase text-sm tracking-widest">Read More</button>
                        </div>
                    </div>
                </div>

                <div id="info" class="tab-content">
                    <div class="max-w-5xl mx-auto space-y-12">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            <div class="p-6 border rounded-sm text-center">
                                <p class="text-xs font-bold text-gray-400 mb-4 uppercase">Akreditasi Institusi</p>
                                <img src="https://www.umn.ac.id/wp-content/uploads/2021/01/akreditasi-a.png" class="h-20 mx-auto" alt="A">
                            </div>
                            <div class="p-6 border rounded-sm text-center">
                                <p class="text-xs font-bold text-gray-400 mb-4 uppercase">Nasional Akreditasi</p>
                                <img src="https://pignatelli.ac.id/wp-content/uploads/2023/10/banpt.png" class="h-20 mx-auto" alt="BAN-PT">
                            </div>
                            <div class="p-6 border rounded-sm text-center">
                                <p class="text-xs font-bold text-gray-400 mb-4 uppercase">Internasional Akreditasi</p>
                                <img src="https://www.umn.ac.id/wp-content/uploads/2021/01/asiin.png" class="h-20 mx-auto" alt="ASIIN">
                            </div>
                        </div>

                        <div class="overflow-hidden border border-gray-100 rounded-sm">
                            <table class="w-full text-left">
                                <tr class="border-b bg-gray-50">
                                    <th class="p-4 font-bold text-[#004a7c] w-1/3 text-sm uppercase">Kredit Lulus</th>
                                    <td class="p-4 text-sm">144 SKS</td>
                                </tr>
                                <tr class="border-b">
                                    <th class="p-4 font-bold text-[#004a7c] text-sm uppercase">Program Pendidikan</th>
                                    <td class="p-4 text-sm">Sarjana Strata 1 (S1)</td>
                                </tr>
                                <tr class="border-b bg-gray-50">
                                    <th class="p-4 font-bold text-[#004a7c] text-sm uppercase">Durasi</th>
                                    <td class="p-4 text-sm">4 Tahun (8 Semester)</td>
                                </tr>
                                <tr>
                                    <th class="p-4 font-bold text-[#004a7c] text-sm uppercase">Gelar</th>
                                    <td class="p-4 text-sm">Sarjana Komputer (S.Kom.)</td>
                                </tr>
                            </table>
                        </div>

                        <div class="space-y-4">
                            <div class="border border-gray-200 rounded-sm overflow-hidden">
                                <button onclick="toggleAccordion('visi-misi-content', 'icon-1')" class="w-full flex justify-between items-center p-5 bg-gray-50 hover:bg-gray-100 transition-all text-left">
                                    <span class="font-bold text-[#004a7c] uppercase tracking-widest text-sm">Visi & Misi Program Studi</span>
                                    <i id="icon-1" class="fas fa-chevron-down transition-transform"></i>
                                </button>
                                <div id="visi-misi-content" class="hidden p-8 bg-white border-t border-gray-100">
                                    <div class="grid md:grid-cols-2 gap-10">
                                        <div>
                                            <h5 class="font-bold text-[#004a7c] mb-3 uppercase text-xs tracking-tighter">Visi</h5>
                                            <p class="text-gray-600 text-sm leading-relaxed italic">"Menjadi program studi yang unggul dalam bidang industrial software engineering, berorientasi global, menjunjung tinggi nilai-nilai integritas dan bersemangat kebhinekaan.</p>
                                        </div>
                                        <div>
                                            <h5 class="font-bold text-[#004a7c] mb-3 uppercase text-xs tracking-tighter">Misi</h5>
                                            <div class="text-gray-600 text-sm space-y-2 list-disc pl-4">
                                                <li>Menyelenggarakan pendidikan berkualitas internasional di bidang rekayasa perangkat lunak dengan fokus pada Agile Development, Cloud Computing, dan kualitas kode.</li>
                                                <li>Melaksanakan penelitian terapan yang solutif di bidang arsitektur sistem pintar, automasi pengujian koding, dan ekosistem komputasi awan modern.</li>
                                                <li>Membangun kolaborasi strategis dengan industri software global serta komunitas untuk mendorong hilirisasi produk perangkat lunak bernilai guna tinggi.</li>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="border border-gray-200 rounded-sm overflow-hidden">
                                <button onclick="toggleAccordion('capaian-content', 'icon-3')" class="w-full flex justify-between items-center p-5 bg-gray-50 hover:bg-gray-100 transition-all text-left">
                                    <span class="font-bold text-[#004a7c] uppercase tracking-widest text-sm">Capaian Pembelajaran</span>
                                    <i id="icon-3" class="fas fa-chevron-down transition-transform"></i>
                                </button>
                                <div id="capaian-content" class="hidden p-8 bg-white border-t border-gray-100">
                                    <p class="text-gray-600 text-sm leading-loose">Mahasiswa akan memiliki kapabilitas mendalam dalam menganalisis kebutuhan sistem perangkat lunak yang kompleks, mengimplementasikan algoritma efisien ke dalam kode program yang bersih (*clean code*), mengelola otomatisasi *deployment pipeline* (CI/CD), melakukan pengujian sistem secara berkala, serta memimpin tim pengembangan berbasis metodologi Agile.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-[#004a7c] rounded-sm p-10 md:p-16 text-white relative overflow-hidden mb-12 mt-12">
                    <div class="flex flex-col md:flex-row items-center gap-10">
                        <div class="flex-1 italic text-lg leading-loose text-justify">
                            "Kurikulum Rekayasa Perangkat Lunak Upitra sangat menantang dan selaras dengan kebutuhan industri teknologi modern. Saya tidak hanya diajari koding, tetapi juga diajari cara merancang arsitektur microservices dan sistem cloud yang terdistribusi secara aman."
                        </div>
                        <div class="text-right flex flex-col items-end">
                            <img src="https://i.pravatar.cc/100?img=33" class="w-24 h-24 rounded-full border-4 border-white/20 mb-4" alt="Alumni SE">
                            <p class="font-bold text-xl uppercase tracking-wider">Budi Setiawan</p>
                            <p class="text-sm text-blue-300">Alumni Software Engineering 2024</p>
                        </div>
                    </div>
                </div>

                <div class="border-y border-gray-100 py-10 mb-20">
                    <div class="flex justify-between items-center px-4">
                        <h4 class="text-2xl font-bold text-[#004a7c] uppercase">Admisi & Formulir Pendaftaran</h4>
                        <a href="#" class="text-3xl text-[#004a7c] hover:translate-x-3 transition-transform duration-300">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-10">
                        <h2 class="text-[#004a7c] font-bold text-3xl uppercase tracking-tight">Berita</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @if($beritaProdi->count() > 0)
                            @foreach($beritaProdi as $item)
                                <div class="group cursor-pointer">
                                    <div class="overflow-hidden rounded-sm mb-4 bg-gray-100">
                                        <img src="{{ $item->image ? asset('images/news/' . $item->image) : 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800' }}" 
                                             class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500" 
                                             alt="{{ $item->title }}">
                                    </div>
                                    <h4 class="font-bold text-[#004a7c] leading-tight group-hover:text-blue-500 transition mb-2">{{ $item->title }}</h4>
                                    <p class="text-gray-500 text-xs line-clamp-3 text-justify">{{ $item->content }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="group cursor-pointer">
                                <div class="overflow-hidden rounded-sm mb-4">
                                    <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <h4 class="font-bold text-[#004a7c] leading-tight group-hover:text-blue-500 transition">Mahasiswa SE Upitra Sabet Juara Pertama di Hackathon Nasional 2026</h4>
                            </div>
                            <div class="group cursor-pointer">
                                <div class="overflow-hidden rounded-sm mb-4">
                                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=800" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <h4 class="font-bold text-[#004a7c] leading-tight group-hover:text-blue-500 transition">Workshop Implementasi DevSecOps & Otomatisasi CI/CD Pipeline Industri</h4>
                            </div>
                            <div class="group cursor-pointer">
                                <div class="overflow-hidden rounded-sm mb-4">
                                    <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=800" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <h4 class="font-bold text-[#004a7c] leading-tight group-hover:text-blue-500 transition">Pengembangan Aplikasi Mobile Skala Enterprise Menggunakan Arsitektur Clean Code</h4>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </section>

        <section id="kemahasiswaan" class="main-section hidden">
            <main class="container mx-auto px-6 py-20">
                <div class="flex max-w-4xl mx-auto mb-16 shadow-sm">
                    <button id="btn-calon" onclick="switchSubTab('calon')" class="w-1/2 bg-[#004a7c] text-white py-5 font-bold uppercase text-xl tracking-tighter rounded-l-sm transition-all">
                        Calon Mahasiswa
                    </button>
                    <button id="btn-aktif" onclick="switchSubTab('aktif')" class="w-1/2 bg-gray-50 text-[#004a7c] py-5 font-bold uppercase text-lg tracking-tight transition-all">
                        Mahasiswa Aktif
                    </button>
                </div>

                <div id="sub-calon" class="sub-tab-content space-y-4 max-w-5xl mx-auto">
                    <div class="border border-gray-200 rounded-sm overflow-hidden">
                        <button onclick="toggleAccordion('prospek-v', 'icon-v1')" class="w-full flex justify-between items-center p-5 bg-gray-50 hover:bg-gray-100 transition-all text-left">
                            <span class="font-bold text-[#004a7c] uppercase tracking-widest text-sm">Prospek Karir</span>
                            <i id="icon-v1" class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div id="prospek-v" class="hidden p-8 bg-white border-t border-gray-100">
                            <p class="text-sm text-gray-600 mb-4 leading-loose">Lulusan program studi Software Engineering FST Upitra siap bersaing menduduki berbagai posisi vital di industri perangkat lunak global maupun nasional. Beberapa profil karir andalan di antaranya:</p>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm font-semibold text-gray-700">
                                <ul class="space-y-1"><li>• Full-Stack Software Engineer</li><li>• DevOps Specialist</li><li>• Mobile App Developer</li></ul>
                                <ul class="space-y-1"><li>• Software Architect</li><li>• QA Automation Engineer</li><li><li>• Cloud Engineer</li></ul>
                                <ul class="space-y-1"><li>• Technical Product Manager</li></ul>
                            </div>
                        </div>
                    </div>
                    <div class="border border-gray-200 rounded-sm overflow-hidden">
                        <button onclick="toggleAccordion('studi-v', 'icon-v2')" class="w-full flex justify-between items-center p-5 bg-gray-50 hover:bg-gray-100 transition-all text-left">
                            <span class="font-bold text-[#004a7c] uppercase tracking-widest text-sm">Studi Lanjut</span>
                            <i id="icon-v2" class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div id="studi-v" class="hidden p-8 bg-white border-t border-gray-100 text-sm text-gray-600">
                            <p>1.Lulusan memiliki kepatuhan terhadap aspek legal, aspek sosial budaya dan etika profesi.<p>
                            <p>2.Lulusan menguasai fundamental rekayasa perangkat lunak diantaranya memiliki pemahaman tentang prinsip-prinsip dan konsep dasar rekayasa perangkat lunak, termasuk analisis kebutuhan, desain, konstruksi, pengujian, pemeliharaan, dan manajemen proyek perangkat lunak.<p>
                            <p>3.Lulusan memiliki kemampuan analisis, problem solving, dan keterampilan otomatisasi proses rekayasa perangkat lunak melalui implementasi manajemen proyek perangkat lunak yang sesuai kebutuhan industri/organisasi.<p>
                            <p>4.Lulusan memiliki kemampuan menghasilkan perangkat lunak multi platform sesuai dengan kebutuhan organisasi atau industri.<p>
                            <p>5.Lulusan memiliki kemampuan menganalisis dan merencanakan proses pengembangan perangkat lunak yang sesuai dengan kebutuhan industri, serta mengikuti standar dan prosedur yang ditetapkanProfesi Lulusan.<p>
                        </div>
                    </div>
                </div>

                <div id="sub-aktif" class="sub-tab-content hidden space-y-4 max-w-5xl mx-auto">
                    <div class="border border-gray-200 rounded-sm overflow-hidden">
                        <button onclick="toggleAccordion('bimbingan-v', 'icon-a1')" class="w-full flex justify-between items-center p-5 bg-gray-50 hover:bg-gray-100 transition-all text-left">
                            <span class="font-bold text-[#004a7c] uppercase tracking-widest text-sm">Pertemuan Bimbingan Akademik</span>
                            <i id="icon-a1" class="fas fa-chevron-down transition-transform"></i>
                        </button>
                        <div id="bimbingan-v" class="hidden p-8 bg-white border-t border-gray-100">
                            <p class="text-sm text-gray-600 mb-6">Setiap mahasiswa aktif wajib mengikuti sesi bimbingan akademik tatap muka bersama Dosen Penasihat Akademik (PA) sekurang-kurangnya 3 kali dalam satu semester demi memantau kemajuan indeks akademis, evaluasi proyek koding, dan pengisian rencana studi KRS.</p>
                            <button class="px-6 py-2 border border-gray-300 text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 transition">Buku Panduan Akademik</button>
                        </div>
                    </div>
                </div>
            </main>
        </section>
        
        <section id="akademik" class="main-section hidden">
            <main class="container mx-auto px-6 py-20">
                <div class="flex max-w-4xl mx-auto mb-16 rounded-sm shadow-sm border border-gray-200 overflow-hidden">
                    <button id="btn-dosen" onclick="switchAkademikTab('dosen')" class="w-1/2 bg-[#004a7c] text-white py-5 font-bold uppercase text-lg tracking-tight transition-all border-r border-gray-200">
                        Staff & Dosen Pengajar
                    </button>
                    <button id="btn-fasilitas" onclick="switchAkademikTab('fasilitas')" class="w-1/2 bg-gray-50 text-[#004a7c] py-5 font-bold uppercase text-lg tracking-tight transition-all">
                        Fasilitas
                    </button>
                </div>

                <div id="akademik-dosen" class="akademik-tab-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">
                        
                        <div class="flex bg-white border border-gray-100 rounded-sm shadow-sm overflow-hidden p-5 items-center">
                            <div class="w-1/3 max-w-[150px] aspect-[3/4] overflow-hidden rounded-sm bg-gray-50 mr-6 shadow-sm">
                                <img src="https://i.pravatar.cc/300?img=60" class="w-full h-full object-cover" alt="Dosen SE 1">
                            </div>
                            <div class="w-2/3 flex flex-col justify-center py-2">
                                <h4 class="font-bold text-gray-900 text-[17px] leading-tight mb-3">Asst. Prof. Dr. Eng. Niki Prastomo, S.T., M.Sc.</h4>
                                <p class="text-xs text-gray-400 font-medium mb-1"><span class="font-bold text-gray-600">Fakultas :</span> Sains & Teknologi</p>
                                <p class="text-xs text-gray-400 font-medium"><span class="font-bold text-gray-600">Program Studi :</span> Software Engineering</p>
                            </div>
                        </div>

                        <div class="flex bg-white border border-gray-100 rounded-sm shadow-sm overflow-hidden p-5 items-center">
                            <div class="w-1/3 max-w-[150px] aspect-[3/4] overflow-hidden rounded-sm bg-gray-50 mr-6 shadow-sm">
                                <img src="https://i.pravatar.cc/300?img=47" class="w-full h-full object-cover" alt="Dosen SE 2">
                            </div>
                            <div class="w-2/3 flex flex-col justify-center py-2">
                                <h4 class="font-bold text-gray-900 text-[17px] leading-tight mb-3">Arya Wicaksana, S.Kom., M.Eng.Sc. (OCA, CEH)</h4>
                                <p class="text-xs text-gray-400 font-medium mb-1"><span class="font-bold text-gray-600">Fakultas :</span> Sains & Teknologi</p>
                                <p class="text-xs text-gray-400 font-medium"><span class="font-bold text-gray-600">Program Studi :</span> Software Engineering</p>
                            </div>
                        </div>

                        <div class="flex bg-white border border-gray-100 rounded-sm shadow-sm overflow-hidden p-5 items-center">
                            <div class="w-1/3 max-w-[150px] aspect-[3/4] overflow-hidden rounded-sm bg-gray-50 mr-6 shadow-sm">
                                <img src="https://i.pravatar.cc/300?img=11" class="w-full h-full object-cover" alt="Dosen SE 3">
                            </div>
                            <div class="w-2/3 flex flex-col justify-center py-2">
                                <h4 class="font-bold text-gray-900 text-[17px] leading-tight mb-3">Dennis Gunawan, S.Kom., M.Sc.</h4>
                                <p class="text-xs text-gray-400 font-medium mb-1"><span class="font-bold text-gray-600">Fakultas :</span> Sains & Teknologi</p>
                                <p class="text-xs text-gray-400 font-medium"><span class="font-bold text-gray-600">Program Studi :</span> Software Engineering</p>
                            </div>
                        </div>

                        <div class="flex bg-white border border-gray-100 rounded-sm shadow-sm overflow-hidden p-5 items-center">
                            <div class="w-1/3 max-w-[150px] aspect-[3/4] overflow-hidden rounded-sm bg-gray-50 mr-6 shadow-sm">
                                <img src="https://i.pravatar.cc/300?img=32" class="w-full h-full object-cover" alt="Dosen SE 4">
                            </div>
                            <div class="w-2/3 flex flex-col justify-center py-2">
                                <h4 class="font-bold text-gray-900 text-[17px] leading-tight mb-3">Nunik Afriliana, S.Kom., MMSI</h4>
                                <p class="text-xs text-gray-400 font-medium mb-1"><span class="font-bold text-gray-600">Fakultas :</span> Sains & Teknologi</p>
                                <p class="text-xs text-gray-400 font-medium"><span class="font-bold text-gray-600">Program Studi :</span> Software Engineering</p>
                            </div>
                        </div>

                    </div>
                </div>

                <div id="akademik-fasilitas" class="akademik-tab-content hidden">
                    <p class="text-center text-gray-600 max-w-3xl mx-auto mb-12 text-sm leading-relaxed">
                        Untuk menunjang proses belajar - mengajar, UMN menyediakan berbagai fasilitas perkuliahan yang lengkap dan mutakhir, sesuai dengan standar industri. Melalui keberadaan fasilitas tersebut, mahasiswa diajak untuk dekat dengan dunia industri sejak duduk di bangku kuliah dan memiliki kompetensi yang sesuai dengan kebutuhan industri. Dengan begitu, akan mempermudah mahasiswa UMN untuk mendapatkan pekerjaan, bahkan sebelum wisuda.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                        
                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=800" class="w-full h-full object-cover" alt="Lab 1">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Laboratorium Digital Interaction merupakan wadah pembelajaran dari Laboratorium Game Development dan Software Engineering yang difokuskan [...].</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Laboratorium Interaktif Digital</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800" class="w-full h-full object-cover" alt="Lab 2">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Untuk mendukung pelatihan Smart Factory disediakan lab khusus lengkap dengan peralatan dan aplikasi yang dibutuhkan [...].</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Laboratorium Smart Factory</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=800" class="w-full h-full object-cover" alt="Lab 3">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Laboratorium Keamanan Siber dilengkapi dengan berbagai perangkat keras dan perangkat lunak yang dirancang untuk mendukung [...].</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Cyber Security Laboratory</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=800" class="w-full h-full object-cover" alt="Lab 4">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Laboratorium inovatif riset lingkungan berkelanjutan, efisiensi energi bangunan pintar, dan manajemen kelistrikan modern.</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Laboratorium Green Building & Energi</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1535378917042-10a22c95931a?q=80&w=800" class="w-full h-full object-cover" alt="Lab 5">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Laboratorium Kecerdasan Buatan dilengkapi kluster GPU berperforma tinggi untuk deep learning dan computer vision.</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Artificial Intelligence (AI) Lab</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800" class="w-full h-full object-cover" alt="Lab 6">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Laboratorium Big Data merupakan fasilitas pendukung tugas akhir, penelitian, dan proyek akademis yang berfokus pada [...].</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Lab Big Data</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?q=80&w=800" class="w-full h-full object-cover" alt="Lab 7">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Fasilitas eksperimen fisika terapan, dinamika termal komponen perangkat keras, dan simulasi mekanika fluida komputasional.</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Laboratorium Sains Termal & Fluida</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=800" class="w-full h-full object-cover" alt="Lab 8">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Laboratorium ini digunakan untuk pengembangan game berbasis mobile dan desktop. Untuk meningkatkan interaktivitas hasil karya [...].</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Mobile Development Lab</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800" class="w-full h-full object-cover" alt="Lab 9">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Pusat rancang bangun aset multimedia kreatif, game mechanics prototyping, engine integration, dan 3D rendering studio.</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Lab Game Development</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1513828583835-c4988cb276aa?q=80&w=800" class="w-full h-full object-cover" alt="Lab 10">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Pusat pengembangan otomasi perangkat terintegrasi industri, robotika mikrokomputer, serta perancangan sirkuit IoT terapan.</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Lab Automasi Industri</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1601597111158-2fceff292cdc?q=80&w=800" class="w-full h-full object-cover" alt="Lab 11">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">Lingkungan laboratorium sandbox khusus untuk simulasi penetration testing, ethical hacking, serta audit forensik digital.</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Certified Ethical Hacker Lab</h4>
                            </div>
                        </div>

                        <div class="relative bg-white border border-gray-200 rounded-sm overflow-hidden group shadow-sm">
                            <div class="h-52 w-full overflow-hidden bg-gray-100 relative">
                                <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?q=80&w=800" class="w-full h-full object-cover" alt="Lab 12">
                                <div class="absolute inset-0 bg-[#003354]/95 flex flex-col justify-center items-center p-6 text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                                    <p class="text-white text-xs leading-relaxed">UMN bekerja sama dengan Oracle Academy memberikan pembekalan mahasiswa agar dapat mengelola database perusahaan besar. [...].</p>
                                </div>
                            </div>
                            <div class="p-4 text-center border-t bg-gray-50 group-hover:bg-white transition-colors">
                                <h4 class="font-bold text-[#004a7c] text-xs uppercase tracking-wider">Database System Lab</h4>
                            </div>
                        </div>

                    </div>
                </div>

            </main>
        </section>

        <section id="non-akademik" class="main-section hidden py-20 text-center">
            <h2 class="text-4xl font-bold text-[#004a7c] uppercase">Kegiatan Mahasiswa</h2>
            <p>Kegiatan mahasiswa atau Unit Kegiatan Mahasiswa (UKM) UPITRA menjadi wadah bagi mahasiswa untuk mengembangkan soft skills seperti kepemimpinan, komunikasi, kerja sama tim, kreativitas, dan kemampuan organisasi melalui berbagai kegiatan positif dan kolaboratif di lingkungan kampus.<p>

            <p>UPITRA Basketball<p>
            <p>Paduan Suara Mahasiswa(Genta Dikara)<p>
            <p> Keluarga Mahasiswa Katolik<p>
            <p>Persekutuan Mahasiswa Kristen <p>
            <p>Himpunan Mahasiswa Muslim<p>
            <p> UPITRA Futsal <p>
            <p>Seni Tari UPITRA (Sentaru)<p> UPITRA E-Sports <p>
            <p>Upitra Tech Club (UTC)</p>
            <p>Forum Akademik Mahasiswa (FAM)<p> 
            <p>dll <p>
        </section>

        <section id="penelitian" class="main-section hidden py-20 text-center">
            <h2 class="text-4xl font-bold text-[#004a7c] uppercase">Penelitian</h2>
        </section>

        <section id="sertifikasi" class="main-section hidden py-20 text-center">
            <h2 class="text-4xl font-bold text-[#004a7c] uppercase">Training & Sertifikasi</h2>
        </section>

    </div>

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
    </footer>

    <script>
        function switchMainTab(sectionId, element) {
            document.querySelectorAll('.main-section').forEach(s => s.classList.add('hidden'));
            document.getElementById(sectionId).classList.remove('hidden');
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('text-[#004a7c]', 'border-b-2', 'border-[#004a7c]');
                link.classList.add('text-gray-500');
            });
            element.classList.add('text-[#004a7c]', 'border-b-2', 'border-[#004a7c]');
            element.classList.remove('text-gray-500');
            window.scrollTo({ top: 400, behavior: 'smooth' });
        }

        function switchAkademikTab(tabName) {
            document.querySelectorAll('.akademik-tab-content').forEach(c => c.classList.add('hidden'));
            document.getElementById('akademik-' + tabName).classList.remove('hidden');
            
            const btnDosen = document.getElementById('btn-dosen');
            const btnFasilitas = document.getElementById('btn-fasilitas');
            
            if(tabName === 'dosen') {
                btnDosen.classList.add('bg-[#004a7c]', 'text-white'); btnDosen.classList.remove('bg-gray-50', 'text-[#004a7c]');
                btnFasilitas.classList.add('bg-gray-50', 'text-[#004a7c]'); btnFasilitas.classList.remove('bg-[#004a7c]', 'text-white');
            } else {
                btnFasilitas.classList.add('bg-[#004a7c]', 'text-white'); btnFasilitas.classList.remove('bg-gray-50', 'text-[#004a7c]');
                btnDosen.classList.add('bg-gray-50', 'text-[#004a7c]'); btnDosen.classList.remove('bg-[#004a7c]', 'text-white');
            }
        }

        function switchSubTab(tabName) {
            document.querySelectorAll('.sub-tab-content').forEach(c => c.classList.add('hidden'));
            document.getElementById('sub-' + tabName).classList.remove('hidden');
            
            const btnC = document.getElementById('btn-calon');
            const btnA = document.getElementById('btn-aktif');
            
            if(tabName === 'calon') {
                btnC.classList.add('bg-[#004a7c]', 'text-white'); 
                btnC.classList.remove('bg-gray-50', 'text-[#004a7c]');
                
                btnA.classList.add('bg-gray-50', 'text-[#004a7c]'); 
                btnA.classList.remove('bg-[#004a7c]', 'text-white');
            } else {
                btnA.classList.add('bg-[#004a7c]', 'text-white'); 
                btnA.classList.remove('bg-gray-50', 'text-[#004a7c]');
                
                btnC.classList.add('bg-gray-50', 'text-[#004a7c]'); 
                btnC.classList.remove('bg-[#004a7c]', 'text-white');
            }
        }

        function openTab(tabName) {
            document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
            document.getElementById(tabName).classList.add("active");
            const btnD = document.getElementById('btn-deskripsi');
            const btnI = document.getElementById('btn-info');
            if(tabName === 'deskripsi') {
                btnD.classList.add('bg-[#004a7c]', 'text-white'); btnD.classList.remove('bg-gray-50', 'text-[#004a7c]');
                btnI.classList.add('bg-gray-50', 'text-[#004a7c]'); btnI.classList.remove('bg-[#004a7c]', 'text-white');
            } else {
                btnI.classList.add('bg-[#004a7c]', 'text-white'); btnI.classList.remove('bg-gray-50', 'text-[#004a7c]');
                btnD.classList.add('bg-gray-50', 'text-[#004a7c]'); btnD.classList.remove('bg-[#004a7c]', 'text-white');
            }
        }

        function toggleReadMore(btn, targetId = 'read-more-text') {
            const moreText = document.getElementById(targetId);
            moreText.classList.toggle('hidden');
            btn.innerText = moreText.classList.contains('hidden') ? 'READ MORE' : 'SHOW LESS';
        }

        function toggleAccordion(id, iconId) {
            const content = document.getElementById(id);
            const icon = document.getElementById(iconId);
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
    </script>
</body>
</html>