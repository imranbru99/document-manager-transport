<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocumentManagerTransportRecord;
use App\Models\DocumentManagerTransportParty;
use App\Models\DocumentManagerTransportCash;
use App\Models\DocumentManagerTransportCrew;
use App\Models\DocumentManagerTransportSupply;
use App\Models\DocumentManagerTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Document Manager Transport', (string) DocumentManagerTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Document Manager Transport', (string) DocumentManagerTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicline', (string) DocumentManagerTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) DocumentManagerTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Document Manager Transport', (string) DocumentManagerTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicline', (string) DocumentManagerTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
