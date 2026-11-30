<?php

namespace App\Filament\Resources\SubAdmins\Pages;

use App\Filament\Resources\SubAdmins\SubAdminResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSubAdmin extends ViewRecord
{
    protected static string $resource = SubAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
