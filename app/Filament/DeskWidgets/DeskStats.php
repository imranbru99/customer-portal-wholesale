<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerPortalWholesaleRecord;
use App\Models\CustomerPortalWholesaleParty;
use App\Models\CustomerPortalWholesaleCash;
use App\Models\CustomerPortalWholesaleCrew;
use App\Models\CustomerPortalWholesaleSupply;
use App\Models\CustomerPortalWholesaleDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Portal Wholesale', (string) CustomerPortalWholesaleRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Portal Wholesale', (string) CustomerPortalWholesaleParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Umberbarn', (string) CustomerPortalWholesaleCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Berlin', (string) CustomerPortalWholesaleCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Portal Wholesale', (string) CustomerPortalWholesaleSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Umberbarn', (string) CustomerPortalWholesaleDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
