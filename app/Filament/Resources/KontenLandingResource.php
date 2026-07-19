<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KontenLandingResource\Pages;
use App\Models\KontenLanding;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KontenLandingResource extends Resource
{
    protected static ?string $model = KontenLanding::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Konten Halaman';

    protected static ?string $modelLabel = 'Konten Halaman';

    protected static ?string $pluralModelLabel = 'Pengaturan Konten Halaman';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                TextInput::make('kunci')
                    ->label('Kunci (Key)')
                    ->required()
                    ->disabled()
                    ->maxLength(255)
                    ->columnSpanFull(),
                    
                TextInput::make('label')
                    ->label('Deskripsi Label')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Select::make('tipe')
                    ->label('Tipe Konten')
                    ->options([
                        'teks'   => 'Teks Singkat',
                        'angka'  => 'Angka',
                        'gambar' => 'Gambar',
                    ])
                    ->required()
                    ->disabled(),

                Textarea::make('nilai')
                    ->label('Nilai Konten Teks')
                    ->rows(4)
                    ->columnSpanFull()
                    ->visible(fn (callable $get) => in_array($get('tipe'), ['teks', 'angka'])),

                Placeholder::make('preview_gambar')
                    ->label('Gambar Saat Ini')
                    ->content(function ($record) {
                        if ($record && $record->tipe === 'gambar' && $record->nilai) {
                            return new \Illuminate\Support\HtmlString('<img src="' . $record->image_url . '" style="max-height: 250px; border-radius: 12px; border: 1px solid #e2e8f0; margin-top: 8px; object-fit: contain;">');
                        }
                        return 'Belum ada gambar atau baru akan diunggah.';
                    })
                    ->columnSpanFull()
                    ->visible(fn (callable $get) => $get('tipe') === 'gambar'),

                FileUpload::make('nilai_gambar')
                    ->label('Unggah Gambar Baru')
                    ->image()
                    ->directory('konten')
                    ->disk('public')
                    ->columnSpanFull()
                    ->visible(fn (callable $get) => $get('tipe') === 'gambar'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('grup')
                    ->label('Grup')
                    ->sortable()
                    ->badge()
                    ->searchable(),

                TextColumn::make('label')
                    ->label('Bagian')
                    ->searchable()
                    ->wrap(),

                TextColumn::make('nilai')
                    ->label('Isi Konten')
                    ->limit(50)
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->tipe === 'gambar') {
                            return 'Terlampir (Gambar)';
                        }
                        return $state;
                    })
                    ->wrap(),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make()
                    ->label('Ubah'),
            ])
            ->bulkActions([
                // no bulk delete
            ])
            ->defaultSort('grup');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKontenLandings::route('/'),
            'edit'  => Pages\EditKontenLanding::route('/{record}/edit'),
        ];
    }
}
