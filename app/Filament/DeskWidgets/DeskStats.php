<?php

namespace App\Filament\DeskWidgets;

use App\Models\PaymentTrackerHotelRecord;
use App\Models\PaymentTrackerHotelParty;
use App\Models\PaymentTrackerHotelCash;
use App\Models\PaymentTrackerHotelCrew;
use App\Models\PaymentTrackerHotelSupply;
use App\Models\PaymentTrackerHotelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payment Tracker Hotel', (string) PaymentTrackerHotelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payment Tracker Hotel', (string) PaymentTrackerHotelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitmill', (string) PaymentTrackerHotelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) PaymentTrackerHotelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payment Tracker Hotel', (string) PaymentTrackerHotelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitmill', (string) PaymentTrackerHotelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
