<?php

namespace App\Filament\Resources\Kegiatans;

use App\Filament\Exports\KegiatanExporter;
use App\Filament\Resources\Kegiatans\Pages\CreateKegiatan;
use App\Filament\Resources\Kegiatans\Pages\EditKegiatan;
use App\Filament\Resources\Kegiatans\Pages\ListKegiatans;
use App\Models\Kegiatan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ExportBulkAction;
use Filament\Actions\ExportAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KegiatanResource extends Resource
{
    protected static ?string $model = Kegiatan::class;

    protected static ?string $navigationLabel = 'Kegiatan';

    protected static ?string $modelLabel = 'Kegiatan';

    protected static ?string $pluralModelLabel = 'Daftar Kegiatan';

    protected static ?int $navigationSort = 1;

    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return 'heroicon-o-calendar-days';
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            \Filament\Schemas\Components\Group::make()->schema([
                Section::make('Informasi Utama')
                    ->description('Isi data pokok kegiatan GRADASI.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('judul')
                                ->label('Judul Kegiatan')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),

                            Select::make('episode_id')
                                ->label('Episode GRADASI')
                                ->relationship('episode', 'nama')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->helperText('Pilih episode untuk kegiatan ini')
                                ->columnSpanFull(),
                        ]),

                        Textarea::make('deskripsi')
                            ->label('Deskripsi Kegiatan')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                Section::make('Detail Pelaksanaan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('lokasi')
                                ->label('Lokasi')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),

                            Grid::make(2)->schema([
                                DatePicker::make('tanggal_mulai')
                                    ->label('Tanggal Mulai')
                                    ->required()
                                    ->prefixIcon('heroicon-m-calendar')
                                    ->native(false),

                                DatePicker::make('tanggal_selesai')
                                    ->label('Tanggal Selesai')
                                    ->prefixIcon('heroicon-m-calendar')
                                    ->native(false),
                            ])->columnSpanFull(),
                        ]),
                    ]),

                Section::make('Galeri Kegiatan')
                    ->description('Unggah banyak foto sekaligus yang otomatis terhubung ke kegiatan ini.')
                    ->schema([
                        FileUpload::make('galeri_photos')
                            ->label('Pilih Foto (Bisa Lebih Dari Satu)')
                            ->multiple()
                            ->image()
                            ->disk('public')
                            ->directory('galeri')
                            ->maxSize(5120)
                            ->helperText('Format: JPG, PNG, WEBP. Maks 5MB. Foto yang diunggah akan otomatis ditambahkan ke menu Galeri Foto dan terkait dengan kegiatan ini.')
                            ->columnSpanFull(),
                    ]),
            ])->columnSpan(['lg' => 2]),

            \Filament\Schemas\Components\Group::make()->schema([
                Section::make('Media & Pengaturan')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->label('Thumbnail Kegiatan')
                            ->image()
                            ->directory('kegiatan/thumbnails')
                            ->disk('public')
                            ->maxSize(2048)
                            ->hiddenOn('view')
                            ->helperText('Rekomendasi: 1200×675px (rasio 16:9). Maks 2MB.')
                            ->columnSpanFull(),
                        Toggle::make('add_to_gallery')
                            ->label('Tambahkan ke Galeri Foto')
                            ->helperText('Jika aktif, thumbnail ini akan otomatis ditambahkan ke halaman Galeri Foto')
                            ->default(true)
                            ->dehydrated(false),
                    ]),

                Section::make('Statistik Pelaksanaan')
                    ->description('Data capaian untuk ditampilkan di landing page')
                    ->schema([
                        Grid::make(1)->schema([
                            TextInput::make('jumlah_pt')
                                ->label('Jumlah Perguruan Tinggi')
                                ->numeric()
                                ->placeholder('Contoh: 10'),

                            TextInput::make('jumlah_dpl')
                                ->label('Jumlah DPL')
                                ->numeric()
                                ->placeholder('Contoh: 25'),

                            TextInput::make('jumlah_mahasiswa')
                                ->label('Jumlah Mahasiswa')
                                ->numeric()
                                ->placeholder('Contoh: 150'),

                            TextInput::make('jumlah_kecamatan')
                                ->label('Jumlah Kecamatan')
                                ->numeric()
                                ->placeholder('Contoh: 5'),

                            TextInput::make('jumlah_desa')
                                ->label('Jumlah Desa/Kelurahan')
                                ->numeric()
                                ->placeholder('Contoh: 12'),
                        ]),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->disk('public')
                    ->height(60)
                    ->width(100),

                TextColumn::make('judul')
                    ->label('Judul Kegiatan')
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

                TextColumn::make('jumlah_pt')
                    ->label('Jumlah PT')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('jumlah_mahasiswa')
                    ->label('Mahasiswa')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('tanggal_mulai')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('episode_id')
                    ->label('Episode')
                    ->relationship('episode', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('tanggal_mulai', 'desc')
            ->headerActions([
                ExportAction::make()
                    ->exporter(KegiatanExporter::class)
                    ->label('Ekspor Data'),
            ])
            ->actions([
                ViewAction::make()
                    ->label('Detail'),
                EditAction::make()
                    ->label('Ubah'),
                DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Hapus Terpilih'),
                    ExportBulkAction::make()
                        ->exporter(KegiatanExporter::class)
                        ->label('Ekspor Terpilih'),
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
            'index'  => ListKegiatans::route('/'),
            'create' => CreateKegiatan::route('/create'),
            'edit'   => EditKegiatan::route('/{record}/edit'),
        ];
    }
}
