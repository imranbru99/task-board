<?php

namespace App\Filament\DeskWidgets;

use App\Models\WallCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Board', (string) WallCard::query()->count())
                ->description('Cardwall records')
                ->color('primary'),
        ];
    }
}
