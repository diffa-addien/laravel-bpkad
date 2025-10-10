<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $modelLabel = 'Slider Beranda';
    protected static ?string $pluralModelLabel = 'Slider Beranda';
    protected static ?string $navigationGroup = 'Tampilan Depan'; // Grup menu baru


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                SpatieMediaLibraryFileUpload::make('gambar_slide')
                    ->collection('sliders')
                    ->disk('uploads')
                    ->label('Gambar Slide')
                    ->required()
                    ->image()->imageEditor()
                    ->helperText('Rekomendasi resolusi gambar: 1920x1080px.')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('judul')
                    ->maxLength(255),
                Forms\Components\Textarea::make('deskripsi (opsional)')
                    ->maxLength(255),
                Forms\Components\TextInput::make('link_url')
                    ->label('URL Link (Opsional)')
                    ->url()
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_visible')
                    ->label('Tampilkan di Website')
                    ->default(true),
                Forms\Components\TextInput::make('urutan')
                    ->label('Nomor Urut')
                    ->numeric()
                    ->default(0)
                    ->helperText('Urutan slide, diurutkan dari angka terkecil.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('gambar_slide')->collection('sliders')->label('Gambar'),
                Tables\Columns\TextColumn::make('judul')->searchable(),
                Tables\Columns\IconColumn::make('is_visible')->label('Status Tampil')->boolean(),
                Tables\Columns\TextColumn::make('urutan')->label('Urutan')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('urutan', 'asc') // Default sorting berdasarkan urutan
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
            'index' => Pages\ListSliders::route('/'),
        ];
    }    
}