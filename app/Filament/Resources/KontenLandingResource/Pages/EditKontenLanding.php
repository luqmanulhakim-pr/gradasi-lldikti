<?php

namespace App\Filament\Resources\KontenLandingResource\Pages;

use App\Filament\Resources\KontenLandingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKontenLanding extends EditRecord
{
    protected static string $resource = KontenLandingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Pindahkan path gambar yang diunggah ke kolom 'nilai'
        if (isset($data['nilai_gambar']) && $this->record->tipe === 'gambar') {
            $data['nilai'] = $data['nilai_gambar'];
        }
        
        // Hapus field pseudo 'nilai_gambar' agar tidak terjadi error SQL
        unset($data['nilai_gambar']);
        
        return $data;
    }
}
