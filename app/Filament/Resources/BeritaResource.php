<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages;
use App\Models\Berita;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Facades\Filament;

class BeritaResource extends Resource
{
    protected static ?string $model = Berita::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('judul')
                    ->label('Judul Berita')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(string $operation, $state, Forms\Set $set) => in_array($operation, ['create', 'edit']) ? $set('slug', Str::slug($state)) : null),

                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->disabled()
                    ->dehydrated()
                    ->unique(Berita::class, 'slug', ignoreRecord: true),

                SpatieMediaLibraryFileUpload::make('gambar')
                    ->label('Gambar Utama')
                    ->collection('berita')
                    ->disk('uploads')
                    ->image()
                    ->imageEditor()
                    ->required(),

                Forms\Components\RichEditor::make('isi_berita')
                    ->label('Isi Berita')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Hidden::make('user_id')
                    ->required()
                    ->default(function () {
                        $user = Filament::auth()->user(); // Ambil user yang sedang login
                        return $user?->id ?? ''; // Misalnya kamu mau ambil ID user sebagai default
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('gambar')
                    ->label('Gambar')
                    ->collection('berita')
                    ->disk('uploads'),
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul Berita')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('penulis.name')
                    ->label('Penulis')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
        // Daftarkan HANYA halaman index.
        return [
            'index' => Pages\ListBeritas::route('/'),
        ];
    }
}