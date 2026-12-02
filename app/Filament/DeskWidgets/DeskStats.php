<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailAuditLogRecord;
use App\Models\RetailAuditLogParty;
use App\Models\RetailAuditLogCash;
use App\Models\RetailAuditLogCrew;
use App\Models\RetailAuditLogSupply;
use App\Models\RetailAuditLogDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Audit Log', (string) RetailAuditLogRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Audit Log', (string) RetailAuditLogParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietworks', (string) RetailAuditLogCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) RetailAuditLogCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Audit Log', (string) RetailAuditLogSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietworks', (string) RetailAuditLogDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
