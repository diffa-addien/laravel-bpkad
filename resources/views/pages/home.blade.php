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
            <img src="{{ asset('assets/kadis_bpkad.png') }}" alt="Kepala Badan" class="w-full h-auto object-cover">
        </div>
        <div class="md:col-span-2">
            <div class="text-gray-600 leading-relaxed prose max-w-none">
                {{-- Cek apakah data sambutan ada --}}
                @if ($sambutan)
                    {{-- Tampilkan konten sambutan dari database --}}
                    {!! $sambutan->konten !!}
                @else
                    {{-- Teks default jika sambutan belum diisi --}}
                    <p>
                        Assalamu'alaikum Warahmatullahi Wabarakatuh. Puji syukur kehadirat Allah SWT atas rahmat dan karunia-Nya, kami dapat menyajikan informasi melalui website resmi Badan Pengelola Keuangan dan Aset Daerah (BPKAD) Kabupaten Halmahera Timur. Website ini merupakan wujud komitmen kami dalam memberikan pelayanan informasi yang transparan, akuntabel, dan mudah diakses oleh seluruh masyarakat.
                    </p>
                @endif
            </div>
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
                <img src="{{ asset('assets/logo_haltim.png') }}" alt="Lambang Halmahera Timur" class="w-[80%] h-auto mx-auto">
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
            {{-- Lakukan perulangan untuk menampilkan 3 berita terbaru --}}
            @forelse ($beritaTerbaru as $item)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <img src="{{ $item->getFirstMediaUrl('berita') ?: 'https://placehold.co/600x400/e2e8f0/334155?text=Gambar' }}" alt="Gambar Berita" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <p class="text-sm text-gray-500 mb-2"><i class="fas fa-calendar-alt mr-1"></i> {{ $item->created_at->format('d F Y') }}</p>
                        <h3 class="font-bold text-lg mb-2 hover:text-green-600"><a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a></h3>
                        <p class="text-gray-600 text-sm">
                            {{-- Tampilkan potongan berita, hapus tag HTML --}}
                            {!! \Illuminate\Support\Str::limit(strip_tags($item->isi_berita), 100) !!}
                        </p>
                    </div>
                </div>
            @empty
                <div class="md:col-span-3 text-center py-8">
                    <p class="text-gray-500">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('berita.index') }}" class="bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700 transition duration-300">LIHAT SEMUA BERITA</a>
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