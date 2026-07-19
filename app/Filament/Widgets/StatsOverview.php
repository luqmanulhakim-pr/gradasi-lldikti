<?php

namespace App\Filament\Widgets;

use App\Models\Galeri;
use App\Models\Kegiatan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalEpisodes = \App\Models\Episode::count();
        $activeEpisodes = Kegiatan::active()->distinct('episode_id')->count('episode_id');

        return [
            Stat::make('Total Kegiatan', Kegiatan::count())
                ->description('Seluruh kegiatan yang tercatat')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),
                
            Stat::make('Total Galeri', Galeri::count())
                ->description('Foto dokumentasi kegiatan')
                ->descriptionIcon('heroicon-m-photo')
                ->color('success')
                ->chart([3, 5, 7, 4, 3, 6, 8, 5]),
                
            Stat::make('Episode Berjalan', $activeEpisodes . ' / ' . $totalEpisodes)
                ->description('Dari ' . $totalEpisodes . ' episode GRADASI')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('warning')
                ->chart([1, 2, 2, 3, 3, 3, 3, 3]),
        ];
    }
}
