<?php

namespace App\Filament\Resources\Galeris\Pages;

use App\Filament\Resources\Galeris\GaleriResource;
use Filament\Resources\Pages\CreateRecord;

use Illuminate\Database\Eloquent\Model;

class CreateGaleri extends CreateRecord
{
    protected static string $resource = GaleriResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $photos = is_array($data['path_foto']) ? $data['path_foto'] : [$data['path_foto']];
        $models = [];

        foreach ($photos as $photo) {
            $recordData = $data;
            $recordData['path_foto'] = $photo;
            $models[] = static::getModel()::create($recordData);
        }

        return $models[0];
    }
}
