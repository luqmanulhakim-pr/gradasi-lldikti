<?php

namespace App\Filament\Resources\Kegiatans\Pages;

use App\Filament\Resources\Kegiatans\KegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKegiatan extends EditRecord
{
    protected static string $resource = KegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public array $galeriPhotos = [];
    public bool $addToGallery = true;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->galeriPhotos = $data['galeri_photos'] ?? [];
        $this->addToGallery = $data['add_to_gallery'] ?? true;
        unset($data['galeri_photos'], $data['add_to_gallery']);
        
        return $data;
    }

    protected function afterSave(): void
    {
        // 1. Simpan Thumbnail ke Galeri (Jika belum ada dan toggle aktif)
        if ($this->record->thumbnail && $this->addToGallery) {
            $exists = $this->record->galeris()->where('path_foto', $this->record->thumbnail)->exists();
            if (!$exists) {
                $this->record->galeris()->create([
                    'path_foto' => $this->record->thumbnail,
                    'caption' => 'Cover ' . $this->record->judul,
                    'kategori' => 'Lainnya',
                ]);
            }
        }

        // 2. Simpan Multi-foto lainnya ke Galeri
        if (!empty($this->galeriPhotos)) {
            foreach ($this->galeriPhotos as $photoPath) {
                $this->record->galeris()->create([
                    'path_foto' => $photoPath,
                    'caption' => 'Dokumentasi ' . $this->record->judul,
                    'kategori' => 'Lainnya',
                ]);
            }
        }
        
        // Kosongkan agar foto yang baru diunggah tidak menumpuk di tampilan form
        $this->data['galeri_photos'] = [];
    }
}
