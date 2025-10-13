@extends('layouts.app')

@section('content')

{{-- Header Halaman --}}
<section class="bg-gray-800 text-white py-12">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold">{{ $halaman->judul }}</h1>
    </div>
</section>

{{-- Konten Halaman --}}
<div class="bg-white py-16">
    <div class="container mx-auto px-4 max-w-4xl">
        <article class="prose max-w-none text-gray-700 leading-relaxed">
            {{-- Tampilkan gambar header jika ada --}}
            @if($halaman->hasMedia('halaman_header'))
                <img src="{{ $halaman->getFirstMediaUrl('halaman_header') }}" alt="Header {{ $halaman->judul }}" class="w-full h-auto rounded-lg shadow-md mb-8">
            @endif

            {{-- Tampilkan konten dari Rich Editor --}}
            {!! $halaman->konten !!}
        </article>
    </div>
</div>
@endsection