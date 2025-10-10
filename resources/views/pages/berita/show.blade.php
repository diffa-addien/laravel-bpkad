@extends('layouts.app')

@section('content')
<div class="bg-white py-12">
    <div class="container mx-auto px-4 max-w-4xl">

        <article>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $berita->judul }}</h1>

            <div class="text-gray-500 mb-6">
                <span>Oleh: <strong>{{ $berita->penulis->name }}</strong></span>
                <span class="mx-2">&bull;</span>
                <span>Dipublikasikan pada: {{ $berita->created_at->format('d F Y H:i') }}</span>
            </div>

            @if($berita->hasMedia('berita'))
                <img src="{{ $berita->getFirstMediaUrl('berita') }}" alt="Gambar {{ $berita->judul }}" class="w-full h-auto rounded-lg shadow-md mb-8">
            @endif

            <div class="prose max-w-none text-gray-700 leading-relaxed">
                {{-- Tanda {!! !!} penting agar tag HTML dari Rich Editor bisa dirender --}}
                {!! $berita->isi_berita !!}
            </div>
        </article>

        <div class="mt-12">
            <a href="{{ route('berita.index') }}" class="text-green-600 font-semibold hover:text-green-700">
                &larr; Kembali ke Daftar Berita
            </a>
        </div>

    </div>
</div>
@endsection