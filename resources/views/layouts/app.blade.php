<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BPKAD Kabupaten Halmahera Timur</title>

    {{-- CDN Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- CDN Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- CDN Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* Anda bisa menambahkan custom style di sini jika diperlukan */
    </style>
</head>

<body class="bg-gray-50 font-sans">

    <header x-data="{ mobileMenuOpen: false }" class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                {{-- Logo dan Nama Instansi --}}
                <a href="{{ route('home') }}" class="flex items-center space-x-4">
                    <img src="{{ asset('assets/logo_haltim.png') }}" alt="Logo BPKAD" class="h-14">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-red-700">BPKAD</h1>
                        <p class="text-xs text-gray-500">Kabupaten Halmahera Timur</p>
                    </div>
                </a>

                {{-- Navigasi Desktop --}}
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 font-medium">BERANDA</a>

                    {{-- Dropdown Profil --}}
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <a href="#" class="text-gray-700 hover:text-green-600 font-medium flex items-center">
                            PROFIL <i class="fas fa-chevron-down text-xs ml-1"></i>
                        </a>
                        <div x-show="open" x-transition
                            class="absolute -left-4 mt-2 w-48 bg-white rounded-md shadow-lg z-20">
                            {{-- Menggunakan slug yang kita definisikan di KelolaHalamanProfil --}}
                            <a href="{{ route('halaman.show', 'visi') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Visi</a>
                            <a href="{{ route('halaman.show', 'misi') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Misi</a>
                            <a href="{{ route('halaman.show', 'struktur') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Struktur Organisasi</a>
                            <a href="{{ route('halaman.show', 'tupoksi') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Tupoksi</a>
                            <a href="{{ route('profil.pegawai') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Profil Pegawai</a>
                            <a href="{{ route('halaman.show', 'kontak') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Kontak</a>
                        </div>
                    </div>

                    <a href="{{ route('berita.index') }}"
                        class="text-gray-700 hover:text-green-600 font-medium">BERITA</a>

                    {{-- Dropdown Galeri --}}
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <a href="#" class="text-gray-700 hover:text-green-600 font-medium flex items-center">
                            GALERI <i class="fas fa-chevron-down text-xs ml-1"></i>
                        </a>
                        <div x-show="open" x-transition
                            class="absolute -left-4 mt-2 w-48 bg-white rounded-md shadow-lg z-20">
                            <a href="{{ route('galeri.foto') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Galeri Foto</a>
                            <a href="{{ route('galeri.video') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Galeri Video</a>
                        </div>
                    </div>

                    {{-- Dropdown Informasi Publik --}}
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <a href="#" class="text-gray-700 hover:text-green-600 font-medium flex items-center">
                            INFORMASI PUBLIK <i class="fas fa-chevron-down text-xs ml-1"></i>
                        </a>
                        <div x-show="open" x-transition
                            class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg z-20">
                            <a href="{{ route('informasi.produk_hukum') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Produk Hukum</a>
                            <a href="{{ route('informasi.laporan_keuangan') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Laporan Keuangan</a>
                            <a href="{{ route('informasi.agenda') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50">Agenda</a>
                        </div>
                    </div>
                </nav>

                {{-- Tombol Menu Mobile --}}
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 focus:outline-none">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>

            {{-- Tampilan Menu Mobile --}}
            <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" class="md:hidden mt-4">
                <a href="{{ route('home') }}"
                    class="block px-4 py-2 text-gray-700 hover:bg-green-50 rounded">BERANDA</a>

                {{-- Accordion Profil --}}
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-full flex justify-between items-center px-4 py-2 text-gray-700 hover:bg-green-50 rounded">
                        <span>PROFIL</span>
                        <i class="fas" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>
                    <div x-show="open" class="pl-8">
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Visi & Misi</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Struktur
                            Organisasi</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Tupoksi</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Profil Pegawai</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Kontak</a>
                    </div>
                </div>

                <a href="{{ route('berita.index') }}"
                    class="block px-4 py-2 text-gray-700 hover:bg-green-50 rounded">BERITA</a>

                {{-- Accordion Galeri --}}
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-full flex justify-between items-center px-4 py-2 text-gray-700 hover:bg-green-50 rounded">
                        <span>GALERI</span>
                        <i class="fas" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>
                    <div x-show="open" class="pl-8">
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Galeri Foto</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Galeri Video</a>
                    </div>
                </div>

                {{-- Accordion Informasi Publik --}}
                <div x-data="{ open: false }">
                    <button @click="open = !open"
                        class="w-full flex justify-between items-center px-4 py-2 text-gray-700 hover:bg-green-50 rounded">
                        <span>INFORMASI PUBLIK</span>
                        <i class="fas" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    </button>
                    <div x-show="open" class="pl-8">
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Produk Hukum</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Laporan Keuangan</a>
                        <a href="#" class="block py-2 text-sm text-gray-700 hover:text-green-600">Agenda</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white pt-10 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="{{ asset('assets/logo_haltim.png') }}" alt="Logo BPKAD" class="h-12">
                        <div>
                            <h3 class="font-bold text-lg">BPKAD HALTIM</h3>
                            <p class="text-xs">Kabupaten Halmahera Timur</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm mb-4">
                        Jl. Lintas Halmahera, Desa Soagimalaha, Kecamatan Maba, Kabupaten Halmahera Timur, Maluku Utara.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4">TAUTAN TERKAIT</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">Website Pemkab Haltim</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">BKPSDM Haltim</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">BAPPEDA Haltim</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">Inspektorat Haltim</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold text-lg mb-4">LAYANAN APLIKASI</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">SIMDA</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">E-Planning</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm">LPSE</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-4 text-center">
                <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} BPKAD Kabupaten Halmahera Timur. All rights
                    reserved.</p>
            </div>
        </div>
    </footer>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trackVisitor = async () => {
                const today = new Date().toISOString().split('T')[0]; // Format YYYY-MM-DD
                const lastVisit = localStorage.getItem('lastVisitDate');

                if (lastVisit !== today) {
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                        await fetch('/api/track-visitor', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                        });

                        localStorage.setItem('lastVisitDate', today);
                        console.log('Visitor tracked for today.');
                    } catch (error) {
                        console.error('Failed to track visitor:', error);
                    }
                }
            };
            trackVisitor();
        });
    </script>

    <script>
        const ctx = document.getElementById('visitorChartFooter');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! $visitorChartLabels ?? '[]' !!},
                    datasets: [{
                        label: 'Pengunjung Bulan Ini',
                        data: {!! $visitorChartValues ?? '[]' !!},
                        borderColor: '#4ade80', // green-400
                        backgroundColor: 'rgba(74, 222, 128, 0.2)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#9ca3af' }, // gray-400
                            grid: { color: 'rgba(156, 163, 175, 0.2)' }
                        },
                        x: {
                            ticks: { color: '#9ca3af' },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    </script>
</body>

</body>

</html>