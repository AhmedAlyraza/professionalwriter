<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Tables\Actions\Action;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    //To show full width
    protected int | string | array $columnSpan = 'full';

    //for sorting
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(OrderResource::getEloquentQuery())
            ->defaultPaginationPageOption(10)
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('id')
                ->label('Order ID')
                ->searchable()
                ->alignCenter(),

                TextColumn::make('full_name')
                ->sortable()
                ->searchable()
                ->label('Customer Name'),

                TextColumn::make('grand_total')
                ->money('GBP')
                ->sortable(),

                TextColumn::make('status')
                ->badge()
                ->color(fn (string $state):string => match($state){
                    'new' => 'info',
                    'procesing' => 'warning',
                    'delivered' => 'success',
                    'cancelled' => 'danger'
                })
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->sortable()
                ->alignCenter(),

                TextColumn::make('payment_method')
                ->label('Payment Method')
                ->sortable()
                ->searchable()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->alignCenter(),

                TextColumn::make('payment_status')
                ->label('Payment Status')
                ->sortable()
                ->searchable()
                ->badge()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->color(fn (string $state):string => match($state){
                    'pending' => 'warning',
                    'paid' => 'success',
                    'failed' => 'danger'
                })
                ->alignCenter(),

                TextColumn::make('created_at')
                ->label('Order Date')
                ->dateTime('d-M-Y H:i')
            ])
            ->actions([
                Action::make('View Order')
                ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record]))
                ->icon('heroicon-m-eye'),
            ]);
    }
}