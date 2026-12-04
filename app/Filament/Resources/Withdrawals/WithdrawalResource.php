<?php

namespace App\Filament\Resources\Withdrawals;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Filament\Resources\Withdrawals\Pages\ManageWithdrawals;
use App\Models\Withdrawal;
use App\Services\WithdrawalService;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WithdrawalResource extends Resource
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'withdrawals';

    protected static ?string $model = Withdrawal::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Retraits';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Utilisateur')
                    ->relationship('user', 'name')
                    ->required()
                    ->disabled(fn (string $operation): bool => $operation === 'edit'),
                TextInput::make('amount')
                    ->label('Montant')
                    ->required()
                    ->numeric()
                    ->disabled(fn (string $operation): bool => $operation === 'edit'),
                Select::make('method')
                    ->label('Opérateur')
                    ->required()
                    ->options(WithdrawalService::METHODS)
                    ->disabled(fn (string $operation): bool => $operation === 'edit'),
                TextInput::make('account_details')
                    ->label('Compte')
                    ->required()
                    ->disabled(fn (string $operation): bool => $operation === 'edit'),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        Withdrawal::STATUS_PENDING => 'En attente',
                        Withdrawal::STATUS_APPROVED => 'Approuvé',
                        Withdrawal::STATUS_REJECTED => 'Rejeté',
                        Withdrawal::STATUS_PAID => 'Payé',
                    ])
                    ->default(Withdrawal::STATUS_PENDING)
                    ->required(),
                Textarea::make('admin_note')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('amount')
                    ->numeric(),
                TextEntry::make('method'),
                TextEntry::make('account_details'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('admin_note')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('amount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('method')
                    ->searchable(),
                TextColumn::make('account_details')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageWithdrawals::route('/'),
        ];
    }
}
