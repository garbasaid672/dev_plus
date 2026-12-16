<?php

namespace App\Filament\Pages;

use App\Models\Menu;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class Comptes extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Comptes';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected string $view = 'filament.pages.comptes';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User
            && ($user->isAdmin() || ($user->isAssistant() && Menu::isGrantedToAssistants('accounts')));
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(User::query()->when(
                static::isAssistantUser(),
                fn ($query) => $query->where('role', '!=', User::ROLE_ADMIN),
            ))
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Adresse e-mail')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Créer un compte')
                    ->schema($this->accountFormSchema())
                    ->mutateDataUsing(fn (array $data): array => [
                        ...$data,
                        'role' => static::isAssistantUser()
                            ? User::ROLE_ASSISTANT
                            : ($data['role'] ?? User::ROLE_ADMIN),
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Modifier')
                    ->schema($this->accountFormSchema())
                    ->visible(fn (User $record): bool => ! static::isAssistantUser() || $record->role !== User::ROLE_ADMIN)
                    ->mutateDataUsing(fn (array $data, User $record): array => [
                        ...$data,
                        'role' => $record->role,
                    ]),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->icon(Heroicon::OutlinedTrash)
                    ->visible(fn (User $record): bool => $record->getKey() !== auth()->id()
                        && (! static::isAssistantUser() || $record->role !== User::ROLE_ADMIN)),
            ])
            ->emptyStateHeading('Aucun compte')
            ->emptyStateDescription('Créez un compte pour permettre à une personne de se connecter à l’administration.');
    }

    private static function isAssistantUser(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAssistant();
    }

    /**
     * @return array<TextInput>
     */
    private function accountFormSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Nom')
                ->required()
                ->maxLength(255),
            TextInput::make('email')
                ->label('Adresse e-mail')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),
            TextInput::make('password')
                ->label('Mot de passe')
                ->password()
                ->revealable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->minLength(8)
                ->maxLength(255),
        ];
    }
}
