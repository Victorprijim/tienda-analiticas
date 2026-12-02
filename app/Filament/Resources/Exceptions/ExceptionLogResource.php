<?php

namespace App\Filament\Resources\Exceptions;

use App\Filament\Resources\Exceptions\Pages\ListExceptions;
use App\Filament\Resources\Exceptions\Pages\ViewExceptionLog;
use App\Models\ExceptionLog;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExceptionLogResource extends Resource
{
    protected static ?string $model = ExceptionLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $modelLabel = 'excepción';

    protected static ?string $pluralModelLabel = 'excepciones';

    protected static ?int $navigationSort = 6;

    protected static ?string $slug = 'exceptions';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('class')->label('Clase'),
            TextInput::make('created_at')->label('Fecha'),
            Textarea::make('message')->label('Mensaje')->rows(3)->columnSpanFull(),
            TextInput::make('file')->label('Archivo'),
            TextInput::make('line')->label('Línea'),
            TextInput::make('url')->label('URL')->columnSpanFull(),
            TextInput::make('user.name')->label('Usuario'),
            Textarea::make('trace')->label('Traza')->rows(16)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('class')->label('Clase')->searchable()->sortable()->limit(40),
                TextColumn::make('message')->label('Mensaje')->searchable()->limit(60),
                TextColumn::make('file')->label('Archivo')->limit(40)->toggleable(),
                TextColumn::make('line')->label('Línea'),
                TextColumn::make('url')->label('URL')->limit(40)->toggleable(),
                TextColumn::make('user.name')->label('Usuario')->placeholder('Invitado'),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([ViewAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExceptions::route('/'),
            'view' => ViewExceptionLog::route('/{record}'),
        ];
    }
}
