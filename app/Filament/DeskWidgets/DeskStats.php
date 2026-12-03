<?php

namespace App\Filament\DeskWidgets;

use App\Models\RawMaterialTrackerRecord;
use App\Models\RawMaterialTrackerParty;
use App\Models\RawMaterialTrackerCash;
use App\Models\RawMaterialTrackerCrew;
use App\Models\RawMaterialTrackerSupply;
use App\Models\RawMaterialTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Raw Material Tracker', (string) RawMaterialTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Raw Material Tracker', (string) RawMaterialTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldhouse', (string) RawMaterialTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) RawMaterialTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Raw Material Tracker', (string) RawMaterialTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldhouse', (string) RawMaterialTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
