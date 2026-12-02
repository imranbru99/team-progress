<?php

namespace App\Filament\DeskWidgets;

use App\Models\TeamProgress;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Progress', (string) TeamProgress::query()->count())
                ->description('Teamprogress records')
                ->color('primary'),
        ];
    }
}
