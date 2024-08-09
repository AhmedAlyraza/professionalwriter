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
                ->icon(fn (string $state):string => match($state){
                    'new' => 'heroicon-m-sparkles',
                    'procesing' => 'heroicon-m-arrow-path',
                    'delivered' => 'heroicon-m-check-badge',
                    'cancelled' => 'heroicon-m-x-circle'
                })
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->sortable(),

                TextColumn::make('payment_method')
                ->sortable()
                ->searchable()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->label('Payment Method'),

                TextColumn::make('payment_status')
                ->sortable()
                ->searchable()
                ->label('Payment Status')
                ->badge()
                ->formatStateUsing(fn (string $state): string => ucwords($state))
                ->color(fn (string $state):string => match($state){
                    'pending' => 'warning',
                    'paid' => 'success',
                    'failed' => 'danger'
                }),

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
