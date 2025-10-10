<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BPKAD Kabupaten Halmahera Timur</title>

    {{-- CDN Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- CDN Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- CDN Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Anda bisa menambahkan custom style di sini jika diperlukan */
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <header class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('assets/logo_haltim.png') }}" alt="Logo BPKAD" class="h-14">
                    <div>
                        <h1 class="text-lg font-bold text-gray-800">BPKAD</h1>
                        <p class="text-sm text-gray-600">Badan Pengelola Keuangan dan Aset Daerah</p>
                        <p class="text-xs text-gray-500">Kabupaten Halmahera Timur</p>
                    </div>
                </div>
                <nav class="hidden md:flex items-center space-x-6">
                    <a href="#" class="text-gray-700 hover:text-green-600 font-medium">BERANDA</a>
                    <a href="#" class="text-gray-700 hover:text-green-600 font-medium">PROFIL</a>
                    <a href="{{ route('berita.index') }}" class="text-gray-700 hover:text-green-600 font-medium">BERITA</a>
                    <a href="#" class="text-gray-700 hover:text-green-600 font-medium">GALERI</a>
                    <a href="#" class="text-gray-700 hover:text-green-600 font-medium">DOKUMEN</a>
                    <a href="#" class="text-gray-700 hover:text-green-600 font-medium">PPID</a>
                </nav>
                <div class="md:hidden">
                    <button class="text-gray-700 focus:outline-none">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white pt-10 pb-6">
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
                <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} BPKAD Kabupaten Halmahera Timur. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>