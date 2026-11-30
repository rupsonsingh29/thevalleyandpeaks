<?php

namespace App\Filament\Resources\SubAdmins\Pages;

use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\SubAdmins\SubAdminResource;
use App\Enums\UserRole;
use App\Models\User;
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
}    }
