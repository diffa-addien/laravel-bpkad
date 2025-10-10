<?php

namespace App\Filament\Pages;

use App\Models\Halaman;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class KelolaHalamanProfil extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Profil';
    protected static ?string $title = 'Halaman Profil';
    protected static string $view = 'filament.pages.kelola-halaman-profil';

    public const PAGES = [
        'sambutan' => 'Sambutan',
        'visi' => 'Visi',
        'misi' => 'Misi',
        'tujuan-dan-sasaran' => 'Tujuan Dan Sasaran',
        'tentang' => 'Tentang',
        'struktur' => 'Struktur Organisasi',
        'tupoksi' => 'Tupoksi',
        'kontak' => 'Kontak',
    ];

    public ?array $data = [];

    // Fungsi mount() tetap sama
    public function mount(): void
    {
        $this->form->fill();
    }

    // --- PERUBAHAN DI SINI ---
    // Hapus parameter $slug dari definisi fungsi
    public function editAction(): Action
    {
        return Action::make('edit')
            ->label('Edit')
            // Ambil argumen di dalam closure fillForm
            ->fillForm(function (array $arguments) {
                $slug = $arguments['slug']; // Ambil slug dari argumen

                // Logika "Get-or-Create"
                $halaman = Halaman::firstOrCreate(
                    ['slug' => $slug],
                    ['judul' => self::PAGES[$slug]]
                );

                return [
                    'judul' => $halaman->judul,
                    'slug' => $halaman->slug,
                    'konten' => $halaman->konten,
                    'gambar' => $halaman->getMedia('halaman_header'),
                ];
            })
            ->form(function (Form $form) {
                return $form->schema([
                    TextInput::make('judul')->disabled(),
                    TextInput::make('slug')->disabled(),
                    SpatieMediaLibraryFileUpload::make('gambar')
                        ->collection('halaman_header')
                        ->disk('uploads')
                        ->label('Gambar Header (Opsional)')
                        ->image()->imageEditor(),
                    RichEditor::make('konten')
                        ->required()
                        ->columnSpanFull(),
                ]);
            })
            // Ambil argumen di dalam closure action
            ->action(function (array $data, array $arguments) {
                $slug = $arguments['slug']; // Ambil slug dari argumen

                $halaman = Halaman::where('slug', $slug)->first();
                $halaman->update(['konten' => $data['konten']]);

                // Sinkronisasi gambar
                if (isset($data['gambar'])) {
                    $halaman->syncFromMediaLibraryRequest($data['gambar'])
                        ->toMediaCollection('halaman_header');
                }

                Notification::make()->title('Halaman berhasil diperbarui')->success()->send();
            });
    }
}