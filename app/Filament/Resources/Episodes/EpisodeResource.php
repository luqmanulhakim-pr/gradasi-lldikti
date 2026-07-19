<?php

namespace App\Filament\Resources\Episodes;

use App\Filament\Resources\Episodes\Pages\ManageEpisodes;
use App\Filament\Resources\Episodes\Pages;
use App\Models\Episode;
use Filament\Forms;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class EpisodeResource extends Resource
{
    protected static ?string $model = Episode::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-queue-list';
    
    protected static ?string $navigationLabel = 'Episode';
    protected static ?string $pluralModelLabel = 'Daftar Episode';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    \Filament\Schemas\Components\Group::make()->schema([
                        \Filament\Schemas\Components\Section::make('Informasi Utama')->schema([
                            TextInput::make('nama')
                                ->label('Nama Episode (Pendek)')
                                ->placeholder('Misal: Episode 4')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('judul')
                                ->label('Judul / Topik Episode')
                                ->placeholder('Misal: Desa Inovatif')
                                ->required()
                                ->maxLength(255),
                            Textarea::make('deskripsi')
                                ->label('Deskripsi Singkat')
                                ->columnSpanFull()
                                ->maxLength(500),
                            \Filament\Forms\Components\RichEditor::make('penjelasan')
                                ->label('Penjelasan Detail Episode')
                                ->columnSpanFull()
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('episodes/penjelasan'),
                        ])->columns(2),
                    ])->columnSpan(['default' => 3, 'md' => 2]),
                    
                    \Filament\Schemas\Components\Group::make()->schema([
                        \Filament\Schemas\Components\Section::make('Media & Tampilan')->schema([
                            FileUpload::make('logo_path')
                                ->label('Logo Episode (Opsional)')
                                ->image()
                                ->disk('public')
                                ->directory('episodes')
                                ->maxSize(2048),
                            FileUpload::make('background_image')
                                ->label('Background Hero (Opsional)')
                                ->image()
                                ->disk('public')
                                ->directory('episodes/backgrounds')
                                ->maxSize(5120),
                            ColorPicker::make('warna')
                                ->label('Warna Aksen')
                                ->default('#1B3A6B'),
                            TextInput::make('link')
                                ->label('Link Eksternal (Opsional)')
                                ->url()
                                ->maxLength(255),
                            TextInput::make('urutan')
                                ->label('Urutan Tampil')
                                ->numeric()
                                ->default(0),
                            Toggle::make('is_active')
                                ->label('Aktif / Tampilkan di Landing Page')
                                ->default(true),
                        ]),
                    ])->columnSpan(['default' => 3, 'md' => 1]),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->disk('public'),
                TextColumn::make('nama')
                    ->label('Episode')
                    ->searchable(),
                TextColumn::make('judul')
                    ->label('Topik')
                    ->searchable(),
                ColorColumn::make('warna')
                    ->label('Warna'),
                TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Status'),
            ])
            ->defaultSort('urutan')
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageEpisodes::route('/'),
        ];
    }
}
