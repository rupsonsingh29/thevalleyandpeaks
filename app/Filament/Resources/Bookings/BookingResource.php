<?php

namespace App\Filament\Resources\Bookings;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | UnitEnum | null $navigationGroup = 'Packages';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('reference')->searchable(),
                TextColumn::make('package.title'),
                TextColumn::make('departure_date')->date(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('email')->copyable(),
                TextColumn::make('phone'),
                TextColumn::make('country')->toggleable(),
                TextColumn::make('travellers'),
                TextColumn::make('total_price')->money(fn (Booking $record) => $record->currency),
                TextColumn::make('special_requests')->limit(40)->toggleable(),
                TextColumn::make('status')->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled']),
            ])
            ->recordActions([
                Action::make('confirm')->requiresConfirmation()
                    ->visible(fn (Booking $record) => $record->status === 'pending')
                    ->action(fn (Booking $record) => $record->update(['status' => 'confirmed'])),
                Action::make('cancel')->color('danger')->requiresConfirmation()
                    ->visible(fn (Booking $record) => $record->status !== 'cancelled')
                    ->action(fn (Booking $record) => $record->update(['status' => 'cancelled'])),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListBookings::route('/')];
    }
}