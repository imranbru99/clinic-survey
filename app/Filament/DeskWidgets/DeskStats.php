<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicSurveyRecord;
use App\Models\ClinicSurveyParty;
use App\Models\ClinicSurveyCash;
use App\Models\ClinicSurveyCrew;
use App\Models\ClinicSurveySupply;
use App\Models\ClinicSurveyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Survey', (string) ClinicSurveyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Survey', (string) ClinicSurveyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerandco', (string) ClinicSurveyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) ClinicSurveyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Survey', (string) ClinicSurveySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerandco', (string) ClinicSurveyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
