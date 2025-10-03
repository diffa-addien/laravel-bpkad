@extends('layouts.app')

@section('content')

<section class="relative h-96 bg-cover bg-center" style="background-image: url('{{ asset('assets/images/hero-image.jpg') }}');">
    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="text-center text-white p-4">
            <h1 class="text-3xl md:text-4xl font-bold">BADAN PENGELOLA KEUANGAN DAN ASET DAERAH</h1>
            <p class="mt-2 text-lg">KABUPATEN HALMAHERA TIMUR</p>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
        <div class="md:col-span-1 flex justify-center">
            <img src="{{ asset('assets/images/kepala-badan.png') }}" alt="Kepala Badan" class="w-48 h-auto object-cover">
        </div>
        <div class="md:col-span-2">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">SELAMAT DATANG DI WEBSITE</h2>
            <h3 class="text-xl font-semibold text-gray-700 mb-4">BPKAD KABUPATEN HALMAHERA TIMUR</h3>
            <p class="text-gray-600 leading-relaxed">
                Assalamu'alaikum Warahmatullahi Wabarakatuh. Puji syukur kehadirat Allah SWT atas rahmat dan karunia-Nya, kami dapat menyajikan informasi melalui website resmi Badan Pengelola Keuangan dan Aset Daerah (BPKAD) Kabupaten Halmahera Timur. Website ini merupakan wujud komitmen kami dalam memberikan pelayanan informasi yang transparan, akuntabel, dan mudah diakses oleh seluruh masyarakat.
                <br><br>
                Melalui media ini, kami berharap dapat menjalin komunikasi yang efektif serta menyebarluaskan informasi mengenai program, kegiatan, dan pengelolaan keuangan daerah.
            </p>
        </div>
    </div>
</section>

<section class="bg-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">KELEMBAGAAN BPKAD</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-center">
            <div class="space-y-6 text-right">
                <div class="flex items-start justify-end space-x-4">
                    <div>
                        <h4 class="font-bold text-lg">VISI & MISI</h4>
                        <p class="text-gray-600 text-sm">Visi dan Misi BPKAD dalam mendukung tata kelola keuangan daerah.</p>
                    </div>
                    <i class="fas fa-bullseye text-3xl text-green-600 w-8"></i>
                </div>
                <div class="flex items-start justify-end space-x-4">
                    <div>
                        <h4 class="font-bold text-lg">TUGAS & FUNGSI</h4>
                        <p class="text-gray-600 text-sm">Rincian tugas pokok dan fungsi dari setiap bidang di BPKAD.</p>
                    </div>
                    <i class="fas fa-tasks text-3xl text-green-600 w-8"></i>
                </div>
            </div>
            <div>
                <img src="{{ asset('assets/images/lambang-haltim.png') }}" alt="Lambang Halmahera Timur" class="w-40 h-auto mx-auto">
            </div>
            <div class="space-y-6 text-left">
                 <div class="flex items-start space-x-4">
                    <i class="fas fa-sitemap text-3xl text-green-600 w-8"></i>
                    <div>
                        <h4 class="font-bold text-lg">STRUKTUR ORGANISASI</h4>
                        <p class="text-gray-600 text-sm">Bagan struktur organisasi resmi BPKAD Halmahera Timur.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <i class="fas fa-users text-3xl text-green-600 w-8"></i>
                    <div>
                        <h4 class="font-bold text-lg">PROFIL PEGAWAI</h4>
                        <p class="text-gray-600 text-sm">Informasi mengenai jajaran pimpinan dan pegawai BPKAD.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">BERITA TERBARU</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="https://placehold.co/600x400/e2e8f0/334155?text=Berita+1" alt="Gambar Berita" class="w-full h-48 object-cover">
                <div class="p-6">
                    <p class="text-sm text-gray-500 mb-2"><i class="fas fa-calendar-alt mr-1"></i> 01 Oktober 2025</p>
                    <h3 class="font-bold text-lg mb-2 hover:text-green-600"><a href="#">Sosialisasi Peraturan Pengelolaan Keuangan Daerah Terbaru</a></h3>
                    <p class="text-gray-600 text-sm">BPKAD Halmahera Timur mengadakan sosialisasi mengenai peraturan terbaru dalam pengelolaan keuangan daerah...</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="https://placehold.co/600x400/e2e8f0/334155?text=Berita+2" alt="Gambar Berita" class="w-full h-48 object-cover">
                <div class="p-6">
                    <p class="text-sm text-gray-500 mb-2"><i class="fas fa-calendar-alt mr-1"></i> 28 September 2025</p>
                    <h3 class="font-bold text-lg mb-2 hover:text-green-600"><a href="#">Optimalisasi Aset Daerah Melalui Program Sertifikasi Tanah</a></h3>
                    <p class="text-gray-600 text-sm">Dalam rangka mengamankan aset daerah, BPKAD bekerja sama dengan BPN untuk melakukan sertifikasi...</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="https://placehold.co/600x400/e2e8f0/334155?text=Berita+3" alt="Gambar Berita" class="w-full h-48 object-cover">
                <div class="p-6">
                    <p class="text-sm text-gray-500 mb-2"><i class="fas fa-calendar-alt mr-1"></i> 25 September 2025</p>
                    <h3 class="font-bold text-lg mb-2 hover:text-green-600"><a href="#">Rapat Koordinasi Penyusunan Laporan Keuangan Pemerintah Daerah</a></h3>
                    <p class="text-gray-600 text-sm">Seluruh OPD diundang dalam rapat koordinasi untuk persiapan penyusunan LKPD tahun anggaran...</p>
                </div>
            </div>
        </div>
        <div class="text-center mt-8">
            <a href="#" class="bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition duration-300">LIHAT SEMUA BERITA</a>
        </div>
    </div>
</section>

<section class="bg-white py-16">
    <div class="container mx-auto px-4 text-center">
         <h2 class="text-3xl font-bold text-gray-800 mb-8">STATISTIK PENGUNJUNG</h2>
         <p class="text-gray-600">Bagian ini akan menampilkan grafik statistik pengunjung website.</p>
         <div class="mt-4 p-4 border rounded-lg">
             <i class="fas fa-chart-bar fa-6x text-gray-300"></i>
             <p class="mt-4 text-gray-400">(Placeholder untuk Grafik)</p>
         </div>
    </div>
</section>

@endsection