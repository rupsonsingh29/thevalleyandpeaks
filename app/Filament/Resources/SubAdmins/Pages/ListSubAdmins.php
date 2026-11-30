<?php

namespace App\Filament\Resources\SubAdmins\Pages;

use App\Filament\Resources\SubAdmins\SubAdminResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubAdmins extends ListRecords
{
    protected static string $resource = SubAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
