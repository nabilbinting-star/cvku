<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Profesional - Muhammad Nabila Ilham</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: #000000; 
            color: #e5e5e5; 
            overflow-x: hidden;
            cursor: none; 
        }

        /* 1. PRELOADER CINEMATIC */
        #preloader {
            position: fixed; inset: 0; background-color: #000; z-index: 99999;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity 1s ease-in-out, visibility 1s ease-in-out;
        }
        .loader-text {
            font-size: 2rem; font-weight: 900; letter-spacing: 0.2em;
            background: linear-gradient(to right, #fff, #6366f1);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            animation: pulse-text 2s infinite alternate;
        }
        .loader-line {
            width: 0; height: 2px; background: #6366f1; margin-top: 10px;
            animation: expand-line 1.5s ease-in-out forwards;
        }
        @keyframes pulse-text { 0% { opacity: 0.5; } 100% { opacity: 1; } }
        @keyframes expand-line { 0% { width: 0; } 100% { width: 200px; } }

        /* 2. CUSTOM CURSOR */
        .cursor-dot, .cursor-outline {
            position: fixed; top: 0; left: 0; transform: translate(-50%, -50%);
            border-radius: 50%; z-index: 999999; pointer-events: none;
        }
        .cursor-dot { width: 8px; height: 8px; background: white; transition: opacity 0.2s; }
        .cursor-outline { 
            width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.5); 
            transition: width 0.2s, height 0.2s, background-color 0.2s; 
        }
        .cursor-hover { width: 60px; height: 60px; background-color: rgba(99, 102, 241, 0.2); border-color: transparent; }

        /* Background Glow */
        .ambient-glow {
            position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 80vw; height: 80vw; background: radial-gradient(circle, rgba(79, 70, 229, 0.08) 0%, rgba(0,0,0,0) 60%);
            z-index: -1; pointer-events: none;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #000; }
        ::-webkit-scrollbar-thumb { background: #222; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #6366f1; }

        .glass-nav { 
            background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(20px); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); 
        }
        
        .card { 
            background: rgba(15, 15, 15, 0.8); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05); 
            transform-style: preserve-3d;
            transition: all 0.4s ease;
        }
        .card:hover {
            border-color: #6366f1;
            box-shadow: 0 10px 30px -10px rgba(99, 102, 241, 0.3);
        }

        .nav-link.active { color: #fff; font-weight: 800; border-bottom: 2px solid #6366f1; padding-bottom: 4px;}
    </style>
</head>
<body class="antialiased selection:bg-indigo-500 selection:text-white pb-20">

    <!-- Preloader -->
    <div id="preloader">
        <h1 class="loader-text text-center text-sm md:text-2xl uppercase">Muhammad Nabila Ilham</h1>
        <div class="loader-line"></div>
    </div>

    <!-- Custom Cursor -->
    <div class="cursor-dot" id="cursor-dot"></div>
    <div class="cursor-outline" id="cursor-outline"></div>
    <div class="ambient-glow"></div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full glass-nav px-8 py-5 z-50 flex justify-between items-center transition-all">
        <div class="font-black text-xl tracking-tighter text-white hover-target">
            M N I <span class="text-indigo-500">.</span>
        </div>
        <ul class="hidden md:flex space-x-12 text-xs font-bold text-gray-500 uppercase tracking-widest">
            <li><a href="#home" class="nav-link transition hover:text-white hover-target">Beranda</a></li>
            <li><a href="#about" class="nav-link transition hover:text-white hover-target">Profil</a></li>
            <li><a href="#skills" class="nav-link transition hover:text-white hover-target">Kompetensi</a></li>
            <li><a href="#projects" class="nav-link transition hover:text-white hover-target">Portofolio</a></li>
        </ul>
        <a href="#contact" class="border border-white text-white px-6 py-2 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-white hover:text-black transition duration-300 hidden md:block hover-target">
            Kontak
        </a>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex flex-col items-center justify-center pt-20 relative px-4">
        <div class="text-center w-full z-10" data-aos="zoom-out" data-aos-duration="1500" data-aos-delay="1000">
            <div class="inline-block border border-gray-800 bg-black px-4 py-1.5 rounded-full text-xs text-indigo-400 mb-8 tracking-widest uppercase font-bold shadow-[0_0_15px_rgba(79,70,229,0.2)]">
                Mahasiswa D3 Multimedia Broadcasting, PENS
            </div>
            
            <h1 class="text-6xl md:text-[8rem] lg:text-[10rem] font-black mb-2 text-white leading-none tracking-tighter uppercase">
                Muhammad <br> Nabila Ilham
            </h1>
            
            <h2 class="text-xl md:text-3xl text-gray-400 font-medium mt-8 h-10">
                <span id="typed-text" class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 font-bold"></span>
            </h2>

            <!-- Tombol Preview CV -->
            <div class="mt-10 flex justify-center hover-target z-20 relative">
                <a href="{{ asset('CV MUHAMMAD NABILA ILHAM.pdf') }}" target="_blank" class="flex items-center gap-3 px-8 py-3.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-bold rounded-full transition-all duration-300 transform hover:-translate-y-1 shadow-[0_0_20px_rgba(79,70,229,0.4)]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    Preview CV
                </a>
            </div>
            
            <!-- Tombol Panah Bawah -->
            <div class="mt-10 flex justify-center hover-target">
                <a href="#about" class="group flex items-center justify-center w-16 h-16 rounded-full border border-gray-600 hover:border-white transition duration-500">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-white transition duration-500 group-hover:translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-32 max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-16 items-center">
            <div class="w-full lg:w-4/12 relative" data-aos="fade-right">
                <div class="aspect-[4/5] rounded-[2rem] overflow-hidden hover-target border border-gray-800" data-tilt data-tilt-max="5">
                    <img src="{{ asset('foto-3d.png') }}" alt="Muhammad Nabila Ilham" class="w-full h-full object-cover grayscale hover:grayscale-0 transition duration-700">
                </div>
            </div>
            
            <div class="w-full lg:w-8/12" data-aos="fade-left">
                <h2 class="text-sm text-indigo-500 font-bold tracking-widest uppercase mb-4">Profil Akademik & Profesional</h2>
                <h3 class="text-4xl font-black text-white mb-6">Multimedia Creator & Visual Storyteller.</h3>
                <p class="text-gray-400 text-lg leading-relaxed mb-6">
                    Saya merupakan Multimedia Creator yang berfokus pada fotografi, videografi, dan pengembangan konten digital. Saat ini saya menempuh pendidikan D3 Multimedia Broadcasting di Politeknik Elektronika Negeri Surabaya (PENS), sekaligus aktif terlibat dalam berbagai proyek dokumentasi dan publikasi kegiatan kampus.
                </p>
                <p class="text-gray-400 text-lg leading-relaxed mb-8">
                    Saya memiliki pengalaman dalam produksi konten visual, dokumentasi event, pengelolaan media sosial, serta desain publikasi digital. Dengan pendekatan *visual storytelling*, saya berupaya menghasilkan karya yang tidak hanya menarik secara visual, tetapi juga mampu menyampaikan pesan secara efektif kepada audiens.
                </p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 border-t border-gray-800 pt-8 mt-8">
                    <div><h4 class="text-white font-bold mb-1">Domisili</h4><p class="text-sm text-gray-500">Gresik, Jawa Timur</p></div>
                    <div><h4 class="text-white font-bold mb-1">Kontak Elektronik</h4><p class="text-sm text-gray-500">nabilbinting@gmail.com</p></div>
                    <div><h4 class="text-white font-bold mb-1">Telepon</h4><p class="text-sm text-gray-500">+6282230385701</p></div>
                    <div><h4 class="text-white font-bold mb-1">Pengalaman</h4><p class="text-sm text-gray-500">2+ Tahun Profesional</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills & Tools Section -->
    <section id="skills" class="py-32 bg-[#050505] border-y border-gray-900">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-sm text-indigo-500 font-bold tracking-widest uppercase text-center mb-2" data-aos="fade-up">Kompetensi Inti</h2>
            <h3 class="text-5xl font-black text-center text-white mb-20" data-aos="fade-up" data-aos-delay="100">Keahlian & Perangkat Lunak.</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="card p-8 rounded-3xl hover-target" data-tilt data-tilt-max="5" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-xl font-bold text-white mb-6 border-b border-gray-800 pb-4">Spesialisasi Utama</h3>
                    <ul class="text-gray-400 text-sm space-y-3">
                        <li>• Event Photography & Videography</li>
                        <li>• Penyuntingan Konten Visual (Editing)</li>
                        <li>• Produksi Media Publikasi Digital</li>
                        <li>• Implementasi Identitas Visual Brand</li>
                    </ul>
                </div>
                
                <div class="card p-8 rounded-3xl hover-target" data-tilt data-tilt-max="5" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-xl font-bold text-white mb-6 border-b border-gray-800 pb-4">Instrumen Produksi</h3>
                    <ul class="text-gray-400 text-sm space-y-3">
                        <li>• Pengoperasian Kamera DSLR</li>
                        <li>• Pengoperasian Kamera Mirrorless</li>
                        <li>• Tata Cahaya (Lighting) & Audio Dasar</li>
                    </ul>
                </div>

                <div class="card p-8 rounded-3xl hover-target" data-tilt data-tilt-max="5" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-xl font-bold text-white mb-6 border-b border-gray-800 pb-4">Perangkat Lunak</h3>
                    <ul class="text-gray-400 text-sm space-y-3">
                        <li>• Adobe Premiere Pro & CapCut</li>
                        <li>• Adobe Lightroom & Photoshop</li>
                        <li>• UI/UX Prototyping (Figma & Canva)</li>
                        <li>• Microsoft Office Suite</li>
                    </ul>
                </div>

                <div class="card p-8 rounded-3xl hover-target" data-tilt data-tilt-max="5" data-aos="fade-up" data-aos-delay="400">
                    <h3 class="text-xl font-bold text-white mb-6 border-b border-gray-800 pb-4">Manajemen Proyek</h3>
                    <ul class="text-gray-400 text-sm space-y-3">
                        <li>• Manajemen Aset via Google Drive</li>
                        <li>• Perencanaan Tugas (Trello / Notion)</li>
                        <li>• Analitik via Meta Business Suite</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects & Experience Section -->
    <section id="projects" class="py-32 max-w-7xl mx-auto px-6">
        <h2 class="text-sm text-indigo-500 font-bold tracking-widest uppercase mb-2" data-aos="fade-right">Dokumentasi Karya</h2>
        <h3 class="text-5xl font-black text-white mb-16" data-aos="fade-right" data-aos-delay="100">Portofolio & Rekam Jejak.</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <a href="LINK_KARYA_3D_DI_SINI" target="_blank" class="block card p-10 rounded-3xl hover-target md:col-span-2 relative overflow-hidden flex flex-col justify-between group" data-tilt data-tilt-max="2" data-aos="fade-up">
                <div class="absolute right-0 top-0 w-64 h-64 bg-indigo-600/10 rounded-bl-full z-0 pointer-events-none transition-all duration-500 group-hover:bg-indigo-600/20 group-hover:scale-110"></div>
                <div class="relative z-10">
                    <span class="text-xs font-bold bg-indigo-600 text-white px-3 py-1 rounded-full mb-6 inline-block">Proyek Akademis Utama</span>
                    <h3 class="text-3xl font-black text-white mb-3">Pengembangan Media Promosi Berbasis Animasi 3D</h3>
                    <p class="text-indigo-400 font-bold text-sm mb-4">Objek Studi: Program Studi Bisnis Digital</p>
                    <p class="text-gray-400 text-sm leading-relaxed max-w-3xl mb-6">Penelitian dan pengembangan media promosi interaktif berbasis animasi 3D. Proyek ini berfokus pada eksplorasi tata letak ruang digital (*environment*) dan teknik *rendering* realistis untuk meningkatkan daya tarik serta nilai kompetitif program studi secara inovatif.</p>
                </div>
                <div class="mt-4 pt-6 border-t border-gray-800/50 flex justify-between items-center relative z-10">
                    <span class="text-indigo-400 font-bold text-sm group-hover:text-white transition-colors duration-300">Lihat Hasil Karya ↗</span>
                    <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-indigo-500 transition-colors duration-300">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </div>
                </div>
            </a>

            <a href="https://www.instagram.com/technogear.pens?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="block card p-10 rounded-3xl hover-target flex flex-col justify-between group" data-tilt data-tilt-max="3" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <span class="text-xs font-bold border border-gray-600 text-gray-400 px-3 py-1 rounded-full mb-6 inline-block">Tahun Publikasi: 2025</span>
                    <h3 class="text-2xl font-bold text-white mb-2">PKKMB X Technogear PENS</h3>
                    <p class="text-gray-500 font-bold text-sm mb-4">Videografer • Divisi Publikasi & Dokumentasi</p>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Bertanggung jawab penuh dalam mendokumentasikan rangkaian acara institusi, mengelola *raw footage* digital, serta merancang kompilasi video *highlight* yang berorientasi pada standar publikasi kampus.</p>
                </div>
                <div class="mt-4 pt-6 border-t border-gray-800/50 flex justify-between items-center">
                    <span class="text-indigo-400 font-bold text-sm group-hover:text-white transition-colors duration-300">Lihat Video di Instagram ↗</span>
                    <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-indigo-500 transition-colors duration-300">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </div>
                </div>
            </a>

            <a href="https://drive.google.com/drive/folders/1tPoEB6Km_zok5Hv-sB1WHGfn1slQTpXJ?usp=sharing" target="_blank" class="block card p-10 rounded-3xl hover-target flex flex-col justify-between group" data-tilt data-tilt-max="3" data-aos="fade-up" data-aos-delay="200">
                <div>
                    <span class="text-xs font-bold border border-gray-600 text-gray-400 px-3 py-1 rounded-full mb-6 inline-block">Tahun Publikasi: 2025</span>
                    <h3 class="text-2xl font-bold text-white mb-2">MMB FEST 2025</h3>
                    <p class="text-gray-500 font-bold text-sm mb-4">Fotografer • Divisi Publikasi & Dokumentasi</p>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Bertindak sebagai fotografer utama dalam menangkap dinamika panggung dan momen *candid*, serta memastikan konsistensi tone visual acara melalui metode *color grading* pada Adobe Lightroom.</p>
                </div>
                <div class="mt-4 pt-6 border-t border-gray-800/50 flex justify-between items-center">
                    <span class="text-indigo-400 font-bold text-sm group-hover:text-white transition-colors duration-300">Lihat Galeri Foto ↗</span>
                    <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-indigo-500 transition-colors duration-300">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </div>
                </div>
            </a>

            <a href="LINK_INSTAGRAM_HIMA_MMB_DI_SINI" target="_blank" class="block card p-10 rounded-3xl hover-target flex flex-col justify-between group" data-tilt data-tilt-max="3" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <span class="text-xs font-bold border border-gray-600 text-gray-400 px-3 py-1 rounded-full mb-6 inline-block">Periode: 2024 - 2025</span>
                    <h3 class="text-2xl font-bold text-white mb-2">HIMA MMB PENS</h3>
                    <p class="text-gray-500 font-bold text-sm mb-4">Staf Departemen Kreatif</p>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Merancang *layout* publikasi digital, mengembangkan *visual assets* untuk kebutuhan kampanye sosial media (Reels), dan mendukung strategi komunikasi visual organisasi kemahasiswaan berbasis ekosistem Figma dan Canva.</p>
                </div>
                <div class="mt-4 pt-6 border-t border-gray-800/50 flex justify-between items-center">
                    <span class="text-indigo-400 font-bold text-sm group-hover:text-white transition-colors duration-300">Lihat Feed Instagram ↗</span>
                    <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-indigo-500 transition-colors duration-300">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </div>
                </div>
            </a>

            <a href="https://www.instagram.com/restojossgandos?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="block card p-10 rounded-3xl hover-target flex flex-col justify-between group" data-tilt data-tilt-max="3" data-aos="fade-up" data-aos-delay="200">
                <div>
                    <span class="text-xs font-bold border border-gray-600 text-gray-400 px-3 py-1 rounded-full mb-6 inline-block">Periode: 2023 - 2024</span>
                    <h3 class="text-2xl font-bold text-white mb-2">PT Indo Bismar & Joss Gandos</h3>
                    <p class="text-gray-500 font-bold text-sm mb-4">Digital Marketing & Multimedia Intern</p>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Mengimplementasikan strategi pemasaran digital, melakukan pengelolaan kanal media sosial, memproduksi materi fotografi produk, serta mengeksekusi konten *short-video* untuk meningkatkan *brand awareness* komersial.</p>
                </div>
                <div class="mt-4 pt-6 border-t border-gray-800/50 flex justify-between items-center">
                    <span class="text-indigo-400 font-bold text-sm group-hover:text-white transition-colors duration-300">Lihat Konten Promosi ↗</span>
                    <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center group-hover:bg-indigo-500 transition-colors duration-300">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-white transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </div>
                </div>
            </a>

        </div>
    </section>

    <!-- Footer & Contact Form Section -->
    <section id="contact" class="pt-32 pb-10 border-t border-gray-900 relative mt-20">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="zoom-in">
                <h2 class="text-5xl md:text-7xl font-black text-white mb-4 tracking-tighter uppercase">Mari Berdiskusi.</h2>
                <p class="text-gray-400 text-lg">Tertarik untuk bekerja sama atau butuh layanan dokumentasi? Silakan isi form di bawah ini.</p>
            </div>

            <!-- FORM KONTAK -->
            <form action="#" method="POST" class="card p-8 md:p-12 rounded-[2.5rem] mb-20 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
                <!-- Laravel CSRF Token (penting nanti jika diseting ke backend) -->
                {{-- @csrf --}}
                
                <div class="mb-6">
                    <label for="email" class="block text-xs font-bold text-indigo-400 mb-3 uppercase tracking-widest">Email Anda</label>
                    <input type="email" id="email" name="email" placeholder="contoh: dosenpembimbing@gmail.com" required 
                           class="w-full bg-black/50 border border-gray-700 rounded-2xl px-6 py-4 text-white hover-target focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300">
                </div>

                <div class="mb-8">
                    <label for="message" class="block text-xs font-bold text-indigo-400 mb-3 uppercase tracking-widest">Keperluan / Pesan</label>
                    <textarea id="message" name="message" rows="5" placeholder="Tuliskan detail proyek, revisi, atau penawaran kerja sama di sini..." required 
                              class="w-full bg-black/50 border border-gray-700 rounded-2xl px-6 py-4 text-white hover-target focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300 resize-none"></textarea>
                </div>

                <button type="submit" class="w-full flex items-center justify-center gap-3 px-8 py-5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-bold rounded-2xl transition-all duration-300 transform hover:-translate-y-1 shadow-[0_0_20px_rgba(79,70,229,0.3)] hover-target">
                    <span class="tracking-wider uppercase text-sm">Kirim Pesan</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>

            <!-- Tautan Email Langsung -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <p class="text-xs text-gray-500 mb-4 uppercase tracking-widest font-bold">Atau hubungi langsung melalui:</p>
                <a href="mailto:nabilbinting@gmail.com" class="text-xl md:text-2xl text-indigo-400 hover:text-white font-bold transition hover-target border-b-2 border-transparent hover:border-indigo-500 pb-1">
                    nabilbinting@gmail.com
                </a>
            </div>
        </div>
        
        <!-- Copyright Bottom -->
        <div class="mt-32 flex flex-col md:flex-row justify-between items-center max-w-7xl mx-auto px-6 text-xs font-bold text-gray-600 uppercase tracking-widest">
            <p>© 2026 Muhammad Nabila Ilham. Dikembangkan dengan Laravel.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="https://www.linkedin.com/in/nabila-ilham" target="_blank" class="hover:text-white transition hover-target">Profil LinkedIn</a>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
    
    <script>
        // 1. Preloader Logic
        window.addEventListener('load', () => {
            setTimeout(() => {
                const preloader = document.getElementById('preloader');
                preloader.style.opacity = '0';
                preloader.style.visibility = 'hidden';
            }, 1800);
        });

        // 2. Custom Cursor Logic
        const cursorDot = document.getElementById("cursor-dot");
        const cursorOutline = document.getElementById("cursor-outline");
        const hoverTargets = document.querySelectorAll(".hover-target, a, button, input, textarea");

        window.addEventListener("mousemove", (e) => {
            const posX = e.clientX;
            const posY = e.clientY;

            cursorDot.style.left = `${posX}px`;
            cursorDot.style.top = `${posY}px`;

            cursorOutline.animate({
                left: `${posX}px`,
                top: `${posY}px`
            }, { duration: 500, fill: "forwards" });
        });

        hoverTargets.forEach(target => {
            target.addEventListener("mouseenter", () => cursorOutline.classList.add("cursor-hover"));
            target.addEventListener("mouseleave", () => cursorOutline.classList.remove("cursor-hover"));
        });

        // 3. AOS & Typed.js
        AOS.init({ once: true, offset: 50 });

        new Typed('#typed-text', {
            strings: ['Spesialis Multimedia.', 'Videografer Acara.', 'Fotografer Profesional.', 'Desainer UI/UX & Animasi 3D.'],
            typeSpeed: 50, backSpeed: 30, backDelay: 2000, loop: true, cursorChar: '|'
        });

        // 4. Navbar ScrollSpy
        const sections = document.querySelectorAll("section");
        const navLinks = document.querySelectorAll(".nav-link");

        window.addEventListener("scroll", () => {
            let current = "";
            sections.forEach((section) => {
                if (pageYOffset >= (section.offsetTop - 300)) {
                    current = section.getAttribute("id");
                }
            });
            navLinks.forEach((link) => {
                link.classList.remove("active");
                if (link.getAttribute("href").includes(current)) link.classList.add("active");
            });
        });
    </script>
</body>
</html>