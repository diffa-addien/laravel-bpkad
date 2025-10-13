@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-10">Galeri Video</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($videos as $video)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    @if($video->embed_url)
                    <div class="aspect-video">
                        <iframe src="{{ $video->embed_url }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen 
                                class="w-full h-full">
                        </iframe>
                    </div>
                    @endif
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800">{{ $video->judul }}</h3>
                        @if($video->deskripsi)
                        <p class="text-sm text-gray-600 mt-1">{{ $video->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    <p>Belum ada video yang diunggah.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $videos->links() }}
        </div>
    </div>
</div>
@endsection