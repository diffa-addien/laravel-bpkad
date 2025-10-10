@extends('layouts.app')

@section('content')

<section 
    x-data="{ activeSlide: 1, slides: {{ $sliders->count() }} }"
    x-init="() => { setInterval(() => { activeSlide = activeSlide === slides ? 1 : activeSlide + 1 }, 5000) }"
    class="relative w-full h-[50vh] overflow-hidden"
>
    @foreach ($sliders as $slider)
        <div
            x-show="activeSlide === {{ $loop->iteration }}"
            class="absolute inset-0 w-full h-[50vh] bg-cover bg-center transition-opacity duration-1000"
            :style="'background-image: url(&quot;{{ $slider->getFirstMediaUrl('sliders') }}&quot;);'"
            x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-1000"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <!-- @if($slider->judul)
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-transparent flex items-center justify-end pr-8">
                <div class="text-right text-white max-w-2xl space-y-4">
                    <h1 class="text-4xl md:text-6xl font-bold leading-tight">{{ $slider->judul }}</h1>
                    @if($slider->deskripsi)
                    <p class="text-xl">{{ $slider->deskripsi }}</p>
                    @endif
                    @if($slider->link_url)
                    <a href="{{ $slider->link_url }}" class="inline-block bg-white text-green-600 font-bold py-3 px-8 rounded-full hover:bg-green-50 transition duration-300 shadow-lg">
                        Selengkapnya →
                    </a>
                    @endif
                </div>
            </div>
            @endif -->
        </div>
    @endforeach

    <!-- Dots -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-2">
        @foreach ($sliders as $index => $slider)
            <button 
                @click="activeSlide = {{ $loop->iteration }}"
                :class="activeSlide === {{ $loop->iteration }} ? 'bg-white' : 'bg-white/50'"
                class="w-3 h-3 rounded-full transition-colors duration-300 hover:bg-white"
            ></button>
        @endforeach
    </div>

    <div class="absolute inset-0 flex items-center justify-between px-6">
        <button 
            @click="activeSlide = activeSlide === 1 ? slides : activeSlide - 1"
            class="bg-white/20 text-white rounded-full w-12 h-12 flex items-center justify-center hover:bg-white/30 transition duration-300 backdrop-blur-sm"
        >
            ‹
        </button>
        <button 
            @click="activeSlide = activeSlide === slides ? 1 : activeSlide + 1"
            class="bg-white/20 text-white rounded-full w-12 h-12 flex items-center justify-center hover:bg-white/30 transition duration-300 backdrop-blur-sm"
        >
            ›
        </button>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="order-2 lg:order-1">
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                @if ($sambutan)
                    {!! $sambutan->konten !!}
                @else
                    <p>
                        Assalamu'alaikum Warahmatullahi Wabarakatuh. Puji syukur kehadirat Allah SWT atas rahmat dan karunia-Nya, kami dapat menyajikan informasi melalui website resmi Badan Pengelola Keuangan dan Aset Daerah (BPKAD) Kabupaten Halmahera Timur. Website ini merupakan wujud komitmen kami dalam memberikan pelayanan informasi yang transparan, akuntabel, dan mudah diakses oleh seluruh masyarakat.
                    </p>
                @endif
            </div>
        </div>
        <div class="order-1 lg:order-2 flex justify-center">
            <img src="{{ asset('assets/kadis_bpkad.png') }}" alt="Kepala Badan" class="w-full max-w-md h-auto rounded-lg shadow-xl">
        </div>
    </div>
</section>

<section class="py-20">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-16">KELEMBAGAAN BPKAD</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <div class="space-y-8">
                <div class="flex items-center justify-end space-x-4">
                    <i class="fas fa-bullseye text-4xl text-green-600"></i>
                    <div class="text-right">
                        <h4 class="font-bold text-xl mb-2">VISI & MISI</h4>
                        <p class="text-gray-600">Visi dan Misi BPKAD dalam mendukung tata kelola keuangan daerah.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end space-x-4">
                    <i class="fas fa-tasks text-4xl text-green-600"></i>
                    <div class="text-right">
                        <h4 class="font-bold text-xl mb-2">TUGAS & FUNGSI</h4>
                        <p class="text-gray-600">Rincian tugas pokok dan fungsi dari setiap bidang di BPKAD.</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('assets/logo_haltim.png') }}" alt="Lambang Halmahera Timur" class="w-48 h-auto">
            </div>
            <div class="space-y-8">
                <div class="flex items-center space-x-4">
                    <div class="text-left">
                        <h4 class="font-bold text-xl mb-2">STRUKTUR ORGANISASI</h4>
                        <p class="text-gray-600">Bagan struktur organisasi resmi BPKAD Halmahera Timur.</p>
                    </div>
                    <i class="fas fa-sitemap text-4xl text-green-600"></i>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-left">
                        <h4 class="font-bold text-xl mb-2">PROFIL PEGAWAI</h4>
                        <p class="text-gray-600">Informasi mengenai jajaran pimpinan dan pegawai BPKAD.</p>
                    </div>
                    <i class="fas fa-users text-4xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">BERITA TERBARU</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse ($beritaTerbaru as $item)
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <img src="{{ $item->getFirstMediaUrl('berita') ?: 'https://placehold.co/600x400/e2e8f0/334155?text=Gambar' }}" alt="Gambar Berita" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <p class="text-xs text-gray-500 mb-3"><i class="fas fa-calendar-alt mr-1"></i> {{ $item->created_at->format('d M Y') }}</p>
                        <h3 class="font-bold text-xl mb-3 line-clamp-2 hover:text-green-600"><a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a></h3>
                        <p class="text-gray-600 text-sm line-clamp-3">
                            {!! \Illuminate\Support\Str::limit(strip_tags($item->isi_berita), 120) !!}
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('berita.index') }}" class="bg-green-600 text-white font-bold py-3 px-8 rounded-full hover:bg-green-700 transition duration-300 shadow-lg">
                LIHAT SEMUA BERITA
            </a>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-gray-800 mb-8">STATISTIK PENGUNJUNG</h2>
        <p class="text-gray-600 mb-8">Grafik statistik pengunjung website.</p>
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-4xl mx-auto">
            <i class="fas fa-chart-line fa-6x text-green-300 mb-4"></i>
            <p class="text-gray-400 text-lg">Integrasikan dengan chart library untuk visualisasi data real-time.</p>
        </div>
    </div>
</section>

@endsection