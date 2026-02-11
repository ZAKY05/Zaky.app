@extends('layout')

@section('content')

<!-- HERO SECTION -->
<section class="text-center mb-20 fade-in-up">
    <div class="mb-8">
        <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-5xl font-bold shadow-2xl">
            ZL
        </div>
    </div>
    <h2 class="text-5xl md:text-6xl font-bold mb-4 gradient-text">
        Zaky Lutfiansyah
    </h2>
    <p class="text-gray-600 text-lg md:text-xl mb-8 max-w-2xl mx-auto">
        Mahasiswa • Web Developer • Laravel Enthusiast
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
        <a href="#contact" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 font-medium">
            Hubungi Saya
        </a>
        <a href="#projects" class="border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-full hover:bg-blue-600 hover:text-white transition-all duration-300 font-medium">
            Lihat Project
        </a>
    </div>
</section>

<!-- TUGAS SECTION -->
<section id="about" class="mb-20">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-8">
            <h3 class="text-3xl md:text-4xl font-bold mb-2 gradient-text">Link Tugas Saya</h3>
            <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Tugas 1 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-gradient-to-br from-blue-500 to-purple-600 text-white w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl">
                        1
                    </div>
                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-3 py-1 rounded-full">Laravel</span>
                </div>
                <h4 class="font-bold text-lg mb-2 text-gray-800">Membuat Repository Github</h4>
                <p class="text-gray-600 text-sm mb-4">
                    repository laravel yang baru kalian buat kemudian upload ke github dan tambahkan kontributor akun github : agungmuliawan (harus ada commit)
                </p>
                <a href="https://github.com/zaky/tugas-crud-mahasiswa" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm group">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    Lihat di GitHub
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Tugas 2 -->
            {{-- <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-gradient-to-br from-purple-500 to-pink-600 text-white w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl">
                        2
                    </div>
                    <span class="bg-purple-100 text-purple-600 text-xs font-semibold px-3 py-1 rounded-full">PHP</span>
                </div>
                <h4 class="font-bold text-lg mb-2 text-gray-800">Sistem Login & Register</h4>
                <p class="text-gray-600 text-sm mb-4">
                    Implementasi sistem autentikasi dengan validasi, session management, dan keamanan password menggunakan Laravel.
                </p>
                <a href="https://github.com/zaky/tugas-auth-system" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm group">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    Lihat di GitHub
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Tugas 3 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-gradient-to-br from-green-500 to-teal-600 text-white w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl">
                        3
                    </div>
                    <span class="bg-green-100 text-green-600 text-xs font-semibold px-3 py-1 rounded-full">MySQL</span>
                </div>
                <h4 class="font-bold text-lg mb-2 text-gray-800">Database Perpustakaan</h4>
                <p class="text-gray-600 text-sm mb-4">
                    Sistem manajemen perpustakaan dengan relasi tabel untuk buku, anggota, dan peminjaman menggunakan Laravel Eloquent.
                </p>
                <a href="https://github.com/zaky/tugas-perpustakaan" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm group">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    Lihat di GitHub
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <!-- Tugas 4 -->
            <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="bg-gradient-to-br from-orange-500 to-red-600 text-white w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl">
                        4
                    </div>
                    <span class="bg-orange-100 text-orange-600 text-xs font-semibold px-3 py-1 rounded-full">API</span>
                </div>
                <h4 class="font-bold text-lg mb-2 text-gray-800">REST API Product</h4>
                <p class="text-gray-600 text-sm mb-4">
                    Pembuatan RESTful API untuk manajemen produk dengan Laravel, lengkap dengan dokumentasi Postman.
                </p>
                <a href="https://github.com/zaky/tugas-rest-api" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm group">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    Lihat di GitHub
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div> --}}
    </div>
</section>

<!-- SKILLS SECTION -->
<section id="skills" class="mb-20">
    <div class="text-center mb-10">
        <h3 class="text-3xl md:text-4xl font-bold mb-2 gradient-text">Keahlian</h3>
        <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto rounded-full"></div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 text-center group">
            <div class="text-4xl mb-3">🚀</div>
            <h4 class="font-semibold text-lg mb-2 group-hover:text-blue-600 transition-colors">Laravel</h4>
            <p class="text-sm text-gray-600">Framework PHP Modern</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 text-center group">
            <div class="text-4xl mb-3">🐘</div>
            <h4 class="font-semibold text-lg mb-2 group-hover:text-blue-600 transition-colors">PHP</h4>
            <p class="text-sm text-gray-600">Backend Development</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 text-center group">
            <div class="text-4xl mb-3">🗄️</div>
            <h4 class="font-semibold text-lg mb-2 group-hover:text-blue-600 transition-colors">MySQL</h4>
            <p class="text-sm text-gray-600">Database Management</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300 text-center group">
            <div class="text-4xl mb-3">🎨</div>
            <h4 class="font-semibold text-lg mb-2 group-hover:text-blue-600 transition-colors">HTML & CSS</h4>
            <p class="text-sm text-gray-600">Frontend Design</p>
        </div>
    </div>
    
    <!-- Additional Skills -->
    <div class="mt-10 grid grid-cols-2 md:grid-cols-3 gap-4 max-w-3xl mx-auto">
        <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-4 rounded-lg text-center border border-blue-100">
            <span class="text-sm font-medium text-gray-700">JavaScript</span>
        </div>
        <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-4 rounded-lg text-center border border-blue-100">
            <span class="text-sm font-medium text-gray-700">Tailwind CSS</span>
        </div>
        <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-4 rounded-lg text-center border border-blue-100">
            <span class="text-sm font-medium text-gray-700">Git & GitHub</span>
        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section id="projects" class="mb-20">
    <div class="text-center mb-10">
        <h3 class="text-3xl md:text-4xl font-bold mb-2 gradient-text">Project Saya</h3>
        <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto rounded-full"></div>
    </div>
    <div class="grid md:grid-cols-2 gap-8">
        <!-- Project 1 -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-2 transition-all duration-300 group">
            <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                <div class="text-white text-6xl">💰</div>
            </div>
            <div class="p-6">
                <div class="flex items-center mb-3">
                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-3 py-1 rounded-full">Laravel</span>
                    <span class="bg-purple-100 text-purple-600 text-xs font-semibold px-3 py-1 rounded-full ml-2">MySQL</span>
                </div>
                <h4 class="font-bold text-xl mb-3 group-hover:text-blue-600 transition-colors">Aplikasi Kasir</h4>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Sistem kasir berbasis Laravel dengan fitur transaksi real-time,
                    laporan penjualan, manajemen produk, dan inventori.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Demo
                    </a>
                    <a href="#" class="text-gray-600 hover:text-gray-700 font-medium text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        GitHub
                    </a>
                </div>
            </div>
        </div>

        <!-- Project 2 -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-2 transition-all duration-300 group">
            <div class="h-48 bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center">
                <div class="text-white text-6xl">🎨</div>
            </div>
            <div class="p-6">
                <div class="flex items-center mb-3">
                    <span class="bg-purple-100 text-purple-600 text-xs font-semibold px-3 py-1 rounded-full">Laravel</span>
                    <span class="bg-pink-100 text-pink-600 text-xs font-semibold px-3 py-1 rounded-full ml-2">Blade</span>
                </div>
                <h4 class="font-bold text-xl mb-3 group-hover:text-blue-600 transition-colors">Portfolio Website</h4>
                <p class="text-gray-600 mb-4 leading-relaxed">
                    Website portfolio pribadi yang responsif menggunakan Laravel dan Blade
                    template dengan desain modern dan interaktif.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        Demo
                    </a>
                    <a href="#" class="text-gray-600 hover:text-gray-700 font-medium text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                        GitHub
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="mb-10">
    <div class="text-center mb-10">
        <h3 class="text-3xl md:text-4xl font-bold mb-2 gradient-text">Hubungi Saya</h3>
        <div class="w-20 h-1 bg-gradient-to-r from-blue-600 to-purple-600 mx-auto rounded-full"></div>
    </div>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white p-8 md:p-10 rounded-2xl shadow-xl">
            <p class="text-gray-600 text-center mb-8">
                Tertarik untuk berkolaborasi atau punya pertanyaan? Jangan ragu untuk menghubungi saya!
            </p>
            <div class="space-y-4">
                <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg border border-blue-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <a href="mailto:zaky@email.com" class="font-medium text-gray-800 hover:text-blue-600">zaky@email.com</a>
                    </div>
                </div>
                <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg border border-blue-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white mr-4">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">GitHub</p>
                        <a href="https://github.com/zaky" target="_blank" class="font-medium text-gray-800 hover:text-blue-600">github.com/zaky</a>
                    </div>
                </div>
                <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg border border-blue-100 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white mr-4">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">LinkedIn</p>
                        <a href="#" class="font-medium text-gray-800 hover:text-blue-600">linkedin.com/in/zaky</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection