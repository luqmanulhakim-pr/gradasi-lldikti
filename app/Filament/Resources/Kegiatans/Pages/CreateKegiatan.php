<?php

namespace App\Filament\Resources\Kegiatans\Pages;

use App\Filament\Resources\Kegiatans\KegiatanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKegiatan extends CreateRecord
{
    protected static string $resource = KegiatanResource::class;

    public array $galeriPhotos = [];
    public bool $addToGallery = true;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->galeriPhotos = $data['galeri_photos'] ?? [];
        $this->addToGallery = $data['add_to_gallery'] ?? true;
        unset($data['galeri_photos'], $data['add_to_gallery']);
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // 1. Simpan Thumbnail ke Galeri (Jika ada dan toggle aktif)
        if ($this->record->thumbnail && $this->addToGallery) {
            $this->record->galeris()->create([
                'path_foto' => $this->record->thumbnail,
                'caption' => 'Cover ' . $this->record->judul,
                'kategori' => 'Lainnya',
            ]);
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
    }
}
