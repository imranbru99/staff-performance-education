<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformanceEducationRecord;
use App\Models\StaffPerformanceEducationParty;
use App\Models\StaffPerformanceEducationCash;
use App\Models\StaffPerformanceEducationCrew;
use App\Models\StaffPerformanceEducationSupply;
use App\Models\StaffPerformanceEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Education', (string) StaffPerformanceEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Education', (string) StaffPerformanceEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Silverroom', (string) StaffPerformanceEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) StaffPerformanceEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Education', (string) StaffPerformanceEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silverroom', (string) StaffPerformanceEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
