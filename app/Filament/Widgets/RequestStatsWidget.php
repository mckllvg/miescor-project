<?php

namespace App\Filament\Widgets;

use App\Models\Request;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RequestStatsWidget extends BaseWidget
{
    public static function canView(): bool
    {
        return \Illuminate\Support\Facades\Auth::user()?->hasPermissionTo('view-request') ?? false;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Requests', Request::count())
                ->description('All time requests')
                ->descriptionIcon('heroicon-m-folder-plus')
                ->color('primary'),

            Stat::make('Pending Requests', Request::pending()->count())
                ->description('Awaiting approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Approved Requests', Request::approved()->count())
                ->description('Successfully approved')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Rejected Requests', Request::rejected()->count())
                ->description('Rejected requests')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('For SAP Processing', Request::forSAPProcessing()->count())
                ->description('Ready for SAP setup')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('info'),
        ];
    }
} 