<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GaleriVideoResource\Pages;
use App\Models\GaleriVideo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class GaleriVideoResource extends Resource
{
    protected static ?string $model = GaleriVideo::class;

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';
    protected static ?string $navigationGroup = 'Galeri'; // Grup Navigasi
    protected static ?string $modelLabel = 'Video Galeri';
    protected static ?string $pluralModelLabel = 'Video Galeri';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('judul')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('deskripsi')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('youtube_url')
                    ->label('URL YouTube')
                    ->required()
                    ->url()
                    ->live(onBlur: true), // 'live' untuk memicu update preview

                // --- PREVIEW IFRAME YOUTUBE ---
                Forms\Components\Placeholder::make('video_preview')
                    ->label('Preview Video')
                    ->content(function ($get) {
                        $url = $get('youtube_url');
                        if (!$url) {
                            return new HtmlString('<em>Tempelkan URL YouTube di atas untuk melihat preview.</em>');
                        }

                        // Ekstrak ID video dari berbagai format URL YouTube
                        preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);

                        if (isset($matches[1])) {
                            $videoId = $matches[1];
                            $embedUrl = "https://www.youtube.com/embed/{$videoId}";
                            return new HtmlString('<iframe class="w-full aspect-video" src="' . $embedUrl . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>');
                        }

                        return new HtmlString('<p class="text-danger-500">URL YouTube tidak valid.</p>');
                    })
                    ->columnSpanFull()
                    // Hanya tampilkan placeholder ini jika ada isi di youtube_url
                    ->visible(fn ($get) => $get('youtube_url')), 
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')->searchable(),
                Tables\Columns\TextColumn::make('youtube_url')
                    ->label('Link YouTube')
                    ->url(fn (GaleriVideo $record): string => $record->youtube_url)
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGaleriVideos::route('/'),
        ];
    }    
}