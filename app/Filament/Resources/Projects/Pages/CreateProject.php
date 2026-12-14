<?php

namespace App\Filament\Resources\Projects\Pages;

use App\Filament\Resources\Projects\ProjectResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;
use Override;

class CreateProject extends CreateRecord
{
    protected static string $resource = ProjectResource::class;

    #[Override]
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make('project_created')
            ->title("Project created: {$this->record->name}")
            ->body('Your project has been created successfully.')
            ->icon(Heroicon::CheckCircle)
            ->iconColor('success');
    }
}
