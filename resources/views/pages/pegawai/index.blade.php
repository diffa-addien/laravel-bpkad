@extends('layouts.app')

@section('content')
<div class="bg-gray-50 py-16" 
     x-data="{ 
         activeTab: '{{ $pegawaiByKelembagaan->keys()->first() ?? 'Sekretariat' }}', 
         modalOpen: false, 
         selectedPegawai: {} 
     }">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-10">Profil Pegawai</h1>

        <div class="mb-8 border-b border-gray-200">
            <nav class="-mb-px flex space-x-6 overflow-x-auto" aria-label="Tabs">
                @foreach ($kelembagaanOrder as $kelembagaan)
                    @if(isset($pegawaiByKelembagaan[$kelembagaan]))
                        <button @click="activeTab = '{{ $kelembagaan }}'"
                                :class="{ 'border-green-500 text-green-600': activeTab === '{{ $kelembagaan }}', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== '{{ $kelembagaan }}' }"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
                            {{ $kelembagaan }}
                        </button>
                    @endif
                @endforeach
            </nav>
        </div>

        <div>
            @foreach ($pegawaiByKelembagaan as $kelembagaan => $pegawaiList)
                <div x-show="activeTab === '{{ $kelembagaan }}'" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                    @forelse ($pegawaiList as $pegawai)
                        <div class="text-center bg-white p-6 rounded-lg shadow-md">
                            <img src="{{ $pegawai->getFirstMediaUrl('pegawai') ?: 'https://ui-avatars.com/api/?name=' . urlencode($pegawai->nama) }}" 
                                 alt="Foto {{ $pegawai->nama }}"
                                 class="w-32 h-32 mx-auto rounded-full object-cover mb-4">
                            <h4 class="font-bold text-lg text-gray-800">{{ $pegawai->nama }}</h4>
                            <p class="text-gray-600">{{ $pegawai->jabatan }}</p>
                            @if($pegawai->nip)
                                <p class="text-sm text-gray-400 mt-1">NIP. {{ $pegawai->nip }}</p>
                            @endif
                            @if($pegawai->deskripsi)
                                <button @click="selectedPegawai = {{ json_encode($pegawai->only(['nama', 'jabatan', 'deskripsi'])) }}; modalOpen = true"
                                        class="mt-4 text-sm text-green-600 font-semibold hover:underline">
                                    Lihat Detail
                                </button>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            <p>Belum ada data pegawai untuk bidang ini.</p>
                        </div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>

    <div x-show="modalOpen" @keydown.escape.window="modalOpen = false" 
         class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4" 
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0">
        <div @click.away="modalOpen = false" 
             class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">
            <div class="p-6">
                <div class="flex justify-between items-center pb-3 border-b">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900" x-text="selectedPegawai.nama"></h3>
                        <p class="text-gray-600" x-text="selectedPegawai.jabatan"></p>
                    </div>
                    <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <div class="mt-4 prose max-w-none" x-html="selectedPegawai.deskripsi"></div>
            </div>
        </div>
    </div>
</div>
@endsection