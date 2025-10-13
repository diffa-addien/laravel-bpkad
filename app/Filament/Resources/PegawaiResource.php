<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Profil';
    protected static ?string $modelLabel = 'Pegawai';
    protected static ?string $pluralModelLabel = 'Pegawai';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                SpatieMediaLibraryFileUpload::make('foto')
                    ->collection('pegawai')
                    ->disk('uploads')
                    ->image()->imageEditor()->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('nama')
                    ->required()->maxLength(255),
                Forms\Components\TextInput::make('jabatan')
                    ->required()->maxLength(255),

                // --- INPUT BARU: KELEMBAGAAN (SELECT) ---
                Forms\Components\Select::make('kelembagaan')
                    ->options([
                        'Sekretariat' => 'Sekretariat',
                        'Bidang Anggaran' => 'Bidang Anggaran',
                        'Bidang Akuntansi' => 'Bidang Akuntansi',
                        'Bidang Aset' => 'Bidang Aset',
                        'Bidang Pendapatan' => 'Bidang Pendapatan',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('nip')
                    ->label('NIP')->maxLength(255),

                // --- INPUT BARU: DESKRIPSI (RICH EDITOR) ---
                Forms\Components\RichEditor::make('deskripsi')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('foto')->collection('pegawai')->circular(),
                Tables\Columns\TextColumn::make('nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('jabatan')->searchable(),

                // --- KOLOM BARU DI TABEL ---
                Tables\Columns\TextColumn::make('kelembagaan')->searchable(),

                Tables\Columns\TextColumn::make('nip')->label('NIP')->searchable(),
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
        return [
            'index' => Pages\ListPegawais::route('/'),
        ];
    }    
}