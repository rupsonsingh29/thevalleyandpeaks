<?php

namespace App\Filament\Resources\SubAdmins\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\SubAdmins\SubAdminResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateSubAdmin extends CreateRecord
{
    protected static string $resource = SubAdminResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $user = new User($data);
        $user->role = UserRole::SubAdmin;
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
