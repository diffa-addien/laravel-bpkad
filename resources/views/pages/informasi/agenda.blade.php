@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 max-w-4xl">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-10">Agenda Kegiatan</h1>

        <div class="space-y-6">
            @forelse ($agenda as $item)
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <p class="text-sm font-semibold text-green-700">{{ $item->tanggal->format('l, d F Y') }}</p>
                    <h3 class="text-xl font-bold text-gray-800 mt-1">{{ $item->judul }}</h3>
                    @if($item->keterangan)
                    <div class="prose max-w-none text-gray-600 mt-2">
                        {!! $item->keterangan !!}
                    </div>
                    @endif
                </div>
            @empty
                <div class="bg-white p-12 rounded-lg shadow-md text-center text-gray-500">
                    <p>Belum ada agenda yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $agenda->links() }}
        </div>
    </div>
</div>
@endsection