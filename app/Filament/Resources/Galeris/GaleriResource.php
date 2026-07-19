<?php

namespace App\Filament\Resources\Galeris;

use App\Filament\Resources\Galeris\Pages\CreateGaleri;
use App\Filament\Resources\Galeris\Pages\EditGaleri;
use App\Filament\Resources\Galeris\Pages\ListGaleris;
use App\Models\Galeri;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GaleriResource extends Resource
{
    protected static ?string $model = Galeri::class;

    protected static ?string $navigationLabel = 'Galeri Foto';

    protected static ?string $modelLabel = 'Foto Galeri';

    protected static ?string $pluralModelLabel = 'Galeri Foto';

    protected static ?int $navigationSort = 2;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-photo';
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            Section::make('Upload Foto')
                ->schema([
                    FileUpload::make('path_foto')
                        ->label('Foto')
                        ->image()
                        ->disk('public')
                        ->required()
                        ->directory('galeri')
                        ->maxSize(5120)
                        ->multiple(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                        ->helperText('Format: JPG, PNG, WEBP. Maks 5MB. Bisa unggah lebih dari 1 foto sekaligus saat tambah data.')
                        ->columnSpanFull(),
                ]),

            Section::make('Informasi Foto')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('caption')
                            ->label('Caption / Judul Foto')
                            ->required()
                            ->maxLength(255),

                        Select::make('kategori')
                            ->label('Kategori')
                            ->options([
                                'KKN'       => 'KKN Tematik',
                                'Workshop'  => 'Workshop',
                                'Pameran'   => 'Pameran & Riset',
                                'Edukasi'   => 'Edukasi Masyarakat',
                                'Apresiasi' => 'Apresiasi & Penghargaan',
                                'Lainnya'   => 'Lainnya',
                            ])
                            ->searchable()
                            ->native(false),

                        Select::make('kegiatan_id')
                            ->label('Terkait Kegiatan')
                            ->relationship('kegiatan', 'judul')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->helperText('Opsional: kaitkan foto ke salah satu kegiatan'),

                        Select::make('episode_id')
                            ->label('Terkait Episode')
                            ->relationship('episode', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->helperText('Pilih episode untuk galeri ini'),

                        TextInput::make('urutan')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('path_foto')
                    ->label('Foto')
                    ->disk('public')
                    ->height(70)
                    ->width(100),

                TextColumn::make('caption')
                    ->label('Caption')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->limit(50),

                TextColumn::make('episode.nama')
                    ->label('Episode')
                    ->sortable()
                    ->badge()
                    ->color(fn ($record) => $record->episode ? $record->episode->warna : 'gray')
                    ->searchable(),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('kegiatan.judul')
                    ->label('Kegiatan Terkait')
                    ->limit(30)
                    ->placeholder('–'),

                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('episode_id')
                    ->label('Episode')
                    ->relationship('episode', 'nama')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'KKN'       => 'KKN Tematik',
                        'Workshop'  => 'Workshop',
                        'Pameran'   => 'Pameran & Riset',
                        'Edukasi'   => 'Edukasi Masyarakat',
                        'Apresiasi' => 'Apresiasi & Penghargaan',
                        'Lainnya'   => 'Lainnya',
                    ]),
            ])
            ->defaultSort('urutan')
            ->actions([
                EditAction::make()->label('Ubah'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Hapus Terpilih'),
                ])->label('Aksi Massal'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListGaleris::route('/'),
            'create' => CreateGaleri::route('/create'),
            'edit'   => EditGaleri::route('/{record}/edit'),
        ];
    }
}
