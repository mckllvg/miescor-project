<?php

namespace App\Filament\Widgets;

use App\Models\Request;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class LatestRequestsWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return \Illuminate\Support\Facades\Auth::user()?->hasPermissionTo('view-request') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Request::query()
                    ->with(['user', 'position'])
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('user.name')
                    ->label('Employee')
                    ->searchable()
                    ->default('N/A'),
                TextColumn::make('email')
                    ->searchable()
                    ->default('N/A'),
                TextColumn::make('position.position')
                    ->label('Position')
                    ->default('N/A'),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ])
                    ->default('pending'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Requested At'),
            ])
            ->paginated(false);
    }
} 