<?php

namespace App\Filament\Resources\SubAdmins;

use App\Enums\UserRole;
use App\Filament\Resources\SubAdmins\Pages\CreateSubAdmin;
use App\Filament\Resources\SubAdmins\Pages\EditSubAdmin;
use App\Filament\Resources\SubAdmins\Pages\ListSubAdmins;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use UnitEnum;

class SubAdminResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'Sub Admin';

    protected static ?string $pluralModelLabel = 'Sub Admins';

    protected static ?string $slug = 'sub-admins';

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    // Only super admins see and use this section
    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    // List only sub admins (never super admins or regular users)
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('role', UserRole::SubAdmin);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true),
            TextInput::make('password')
                ->password()
                ->revealable()
                ->minLength(8)
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->dehydrateStateUsing(fn (string $state) => Hash::make($state))
                ->helperText('Leave blank to keep the current password.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable()->timezone('Asia/Kathmandu'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubAdmins::route('/'),
            'create' => CreateSubAdmin::route('/create'),
            'edit' => EditSubAdmin::route('/{record}/edit'),
        ];
    }
}