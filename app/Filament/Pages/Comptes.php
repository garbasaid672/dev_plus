<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Models\User; // Importation du modele pour la gestion des comptes users
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'accounts';

    protected static ?string $navigationLabel = 'Comptes';

    protected static string|\UnitEnum|null $navigationGroup = 'Gestion';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group'; // Protection de la page de gestion des comptes users

    protected string $view = 'filament.pages.comptes';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User
            && ($user->isAdmin() || ($user->isAssistant() && static::canAssistantAccessMenu()));
    }

    public function table(Table $table): Table
    { // Page de gestion des comptes utilisateurs
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $accountsQuery = User::query();

        if (! $user->isAdmin()) {
            $accountsQuery->whereKey($user->getKey());
        }

        return $table
            ->query($accountsQuery)
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Adresse e-mail')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Rôle')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        User::ROLE_ADMIN => 'Administrateur',
                        User::ROLE_ASSISTANT, User::ROLE_SUPERVISOR => 'Assistant',
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions($user->isAdmin() ? [
                CreateAction::make()
                    ->label('Créer un compte')
                    ->schema($this->accountFormSchema()),
            ] : [])
            ->recordActions($user->isAdmin() ? [
                EditAction::make()
                    ->label('Modifier')
                    ->schema($this->accountFormSchema()),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->icon(Heroicon::OutlinedTrash)
                    ->visible(fn (User $record): bool => $record->getKey() !== auth()->id()),
            ] : [])
            ->emptyStateHeading('Aucun compte')
            ->emptyStateDescription('Créez un compte pour permettre à une personne de se connecter à l’administration.');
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
            Select::make('role')
                ->label('Rôle')
                ->options(fn (string $operation): array => [
                    User::ROLE_ADMIN => 'Administrateur',
                    User::ROLE_ASSISTANT => 'Assistant',
                    ...($operation === 'edit' ? [User::ROLE_SUPERVISOR => 'Assistant (ancien rôle)'] : []),
                ])
                ->default(User::ROLE_ASSISTANT)
                ->required(),
        ];
    }
}
