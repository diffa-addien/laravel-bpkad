<x-filament-panels::page>
    <div class="p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <table class="w-full text-left rtl:text-right">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 font-medium text-gray-900 dark:text-white">Nama Halaman</th>
                    <th class="px-6 py-3 font-medium text-gray-900 dark:text-white text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach (\App\Filament\Pages\KelolaHalamanProfil::PAGES as $slug => $judul)
                    <tr class="border-b dark:border-gray-700">
                        <td class="px-6 py-4">{{ $judul }}</td>
                        <td class="px-6 py-4 text-right">
                            {{-- --- PERUBAHAN DI SINI --- --}}
                            {{-- Panggil action lalu tambahkan ->arguments() --}}
                            {{ $this->editAction()->arguments(['slug' => $slug]) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>