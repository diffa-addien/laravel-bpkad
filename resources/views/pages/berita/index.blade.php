@extends('layouts.app')

@section('content')
<div class="bg-white py-12">
    <div class="container mx-auto px-4">

        <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Berita & Informasi</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($berita as $item)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                    <img src="{{ $item->getFirstMediaUrl('berita') ?: 'https://placehold.co/600x400/e2e8f0/334155?text=Gambar' }}" alt="Gambar Berita" class="w-full h-48 object-cover">
                    <div class="p-6 flex flex-col flex-grow">
                        <p class="text-sm text-gray-500 mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> {{ $item->created_at->format('d F Y') }}
                            <span class="mx-2">|</span>
                            <i class="fas fa-user mr-1"></i> {{ $item->penulis->name }}
                        </p>
                        <h3 class="font-bold text-lg mb-2 text-gray-800 hover:text-green-600 flex-grow">
                            <a href="{{ route('berita.show', $item->slug) }}">
                                {{ $item->judul }}
                            </a>
                        </h3>
                        <a href="{{ route('berita.show', $item->slug) }}" class="mt-4 text-green-600 font-semibold hover:text-green-700 self-start">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-600 text-lg">Belum ada berita yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $berita->links() }}
        </div>

    </div>
</div>
@endsection