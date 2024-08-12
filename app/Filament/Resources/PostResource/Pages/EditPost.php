<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use App\Models\Post;
use Filament\Actions;
use Filament\Pages\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),

            Action::make('visit')
            ->label('Visit')
            ->url(fn (Post $record): string => route('blog.detail', ['slug' => $record->slug]))
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->openUrlInNewTab()
            ->color('success'),

            Action::make('save')
                ->action('save')
                ->label('Save'),
        ];
    }
}