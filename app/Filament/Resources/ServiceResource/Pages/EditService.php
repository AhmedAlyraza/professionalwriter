<?php

namespace App\Filament\Resources\ServiceResource\Pages;

use App\Filament\Resources\ServiceResource;
use App\Models\Service;
use Filament\Actions;
use Filament\Pages\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditService extends EditRecord
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),

            Action::make('visit')
            ->label('Visit')
            ->url(fn (Service $record): string => route('service.detail', ['category_slug' => $record->category->slug,'slug' => $record->slug]))
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->openUrlInNewTab()
            ->color('success'),

            Action::make('save')
                ->action('save')
                ->label('Save'),
        ];
    }



    // protected function mutateFormDataBeforeSave(array $data): array
    // {
    //     $data['content'] = str_replace('&quot;', "'", $data['content']);

    //     return $data;
    // }
}