@extends('layouts.app')

@section('content')
<div x-data="{ lightboxOpen: false, lightboxImage: '' }" class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-10">Galeri Foto</h1>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse ($fotos as $foto)
                <div @click="lightboxOpen = true; lightboxImage = '{{ $foto->getFirstMediaUrl('galeri_foto') }}'" 
                     class="aspect-square bg-gray-200 rounded-lg overflow-hidden cursor-pointer group">
                    <img src="{{ $foto->getFirstMediaUrl('galeri_foto') }}" 
                         alt="{{ $foto->judul }}" 
                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <p>Belum ada foto yang diunggah.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $fotos->links() }}
        </div>
    </div>

    <div x-show="lightboxOpen" @click.away="lightboxOpen = false" 
         class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 p-4" 
         x-transition>
        <img :src="lightboxImage" class="max-w-full max-h-full rounded-lg">
        <button @click="lightboxOpen = false" class="absolute top-4 right-4 text-white text-3xl">&times;</button>
    </div>
</div>
@endsection