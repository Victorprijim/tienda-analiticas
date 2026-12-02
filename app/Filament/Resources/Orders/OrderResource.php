<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $modelLabel = 'pedido';

    protected static ?string $pluralModelLabel = 'pedidos';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('status')->label('Estado de envío')->options(Order::STATUSES)->required(),
            TextInput::make('user.name')->label('Cliente')->disabled()->dehydrated(false),
            TextInput::make('total')->label('Total')->prefix('€')->disabled()->dehydrated(false),
            TextInput::make('shipping_address')->label('Dirección de envío')->disabled()->dehydrated(false),
            Repeater::make('items')->label('Productos')->relationship()->schema([
                TextInput::make('product_name')->label('Producto')->disabled(),
                TextInput::make('quantity')->label('Cantidad')->disabled(),
                TextInput::make('price')->label('Precio')->prefix('€')->disabled(),
            ])->columns(3)->addable(false)->deletable(false)->reorderable(false)->disabled()->dehydrated(false)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Pedido')->prefix('#')->sortable(),
                TextColumn::make('user.name')->label('Cliente')->searchable()->sortable(),
                TextColumn::make('total')->label('Total')->money('EUR')->sortable(),
                SelectColumn::make('status')->label('Estado')->options(Order::STATUSES)->selectablePlaceholder(false),
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->label('Estado')->options(Order::STATUSES),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
