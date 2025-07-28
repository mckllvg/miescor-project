<?php

namespace App\Filament\Exports;

use App\Models\Request;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Tables\Actions\ExportAction;

class RequestExporter extends Exporter
{
    protected static ?string $model = Request::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('reference_number')->label('Reference Number'),
            ExportColumn::make('user.id')->label('Employee ID'),
            ExportColumn::make('user.name')->label('Employee Name'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('personnel_no')->label('Personnel Number'),
            ExportColumn::make('position.position')->label('Position'),
            ExportColumn::make('costcenter_id')->label('Cost Center'),
            ExportColumn::make('wbs_id')->label('WBS'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('created_at')->label('Requested At')->formatStateUsing(fn ($state) => $state?->format('Y-m-d H:i:s')),
            ExportColumn::make('approved_at')->label('Approved At')->formatStateUsing(fn ($state) => $state ? $state->format('Y-m-d H:i:s') : ''),
            ExportColumn::make('sap_processed_at')->label('SAP Processed At')->formatStateUsing(fn ($state) => $state ? $state->format('Y-m-d H:i:s') : ''),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your request export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

}
