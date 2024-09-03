<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Mail\OrderCompleted;
use App\Models\Order;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendEmail')
            ->label('Mark Complete')
            ->color('success')
            ->action(function (Order $record) {

                $record->status = 'delivered';
                $record->save();
                Mail::to($record->email)->send(new OrderCompleted($record));

                Notification::make()
                    ->title('Order marked completed')
                    ->success()
                    ->send();

                // Optionally, return a notification
                // return Redirect::back()->with('success', 'Order marked completed!');
                redirect(request()->header('Referer'));
            })
            ->visible(function (Order $record) {
                // Only show the button if the order status is 'delivered'
                return $record->status === 'new' || $record->status === 'procesing';
            }),


            Actions\DeleteAction::make(),

            Action::make('save')
                ->action('save')
                ->label('Save'),
        ];
    }
}