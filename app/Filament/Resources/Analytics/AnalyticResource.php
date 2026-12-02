<?php

namespace App\Filament\Resources\Analytics;

use App\Filament\Resources\Analytics\Pages\ListAnalytics;
use App\Models\Analytic;
use App\Services\Analytics;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnalyticResource extends Resource
{
    protected static ?string $model = Analytic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $modelLabel = 'analítica';

    protected static ?string $pluralModelLabel = 'analíticas';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('key')->label('Clave')->badge()->formatStateUsing(fn (string $state) => Analytics::keys()[$state] ?? $state)->description(fn (Analytic $record) => $record->key)->searchable()->sortable(),
                TextColumn::make('user.name')->label('Usuario')->placeholder('Invitado')->searchable(),
                TextColumn::make('product.name')->label('Producto')->placeholder('-')->searchable(),
                TextColumn::make('session_id')->label('Sesión')->limit(10)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('metadata')->label('Metadatos')->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_UNESCAPED_UNICODE) : $state)->limit(60)->tooltip(fn (Analytic $record) => json_encode($record->metadata, JSON_UNESCAPED_UNICODE)),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('key')->label('Clave')->options(Analytics::keys())->multiple(),
                Filter::make('created_at')
                    ->label('Fecha')
                    ->schema([
                        DatePicker::make('desde')->label('Desde'),
                        DatePicker::make('hasta')->label('Hasta'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['desde'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                        ->when($data['hasta'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date))),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnalytics::route('/'),
        ];
    }
}
