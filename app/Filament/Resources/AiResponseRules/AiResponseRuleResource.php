<?php

namespace App\Filament\Resources\AiResponseRules;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Filament\Resources\AiResponseRules\Pages\ManageAiResponseRules;
use App\Models\AiResponseRule;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AiResponseRuleResource extends Resource
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'ai_rules';

    protected static ?string $model = AiResponseRule::class;

    protected static ?string $navigationLabel = 'Réponses IA';

    protected static ?string $modelLabel = 'règle de réponse';

    protected static ?string $pluralModelLabel = 'règles de réponse IA';

    protected static string|\UnitEnum|null $navigationGroup = 'Communication';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Type de question')
                    ->placeholder('Ex. Prix et variantes')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Textarea::make('question_examples')
                    ->label('Exemples de questions')
                    ->placeholder("Quels sont vos tarifs ?\nEst-ce disponible en plusieurs versions ?")
                    ->helperText('Ajoutez des formulations ou mots-clés qui aideront l’IA à reconnaître cette demande.')
                    ->rows(4)
                    ->maxLength(5000)
                    ->columnSpanFull(),
                Textarea::make('response_instructions')
                    ->label('Consignes de réponse')
                    ->placeholder('Expliquez les informations à utiliser, le ton et la façon de répondre.')
                    ->required()
                    ->rows(8)
                    ->maxLength(5000)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Ordre de priorité')
                    ->helperText('Les règles avec le plus petit numéro sont présentées en premier.')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->maxValue(65535)
                    ->default(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Règle active')
                    ->default(true)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Type de question')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('question_examples')
                    ->label('Exemples')
                    ->limit(80)
                    ->wrap(),
                TextColumn::make('response_instructions')
                    ->label('Consignes')
                    ->limit(100)
                    ->wrap(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Priorité')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->emptyStateHeading('Aucune règle de réponse')
            ->emptyStateDescription('Créez des consignes pour aider l’IA à répondre aux types de questions fréquents.')
            ->recordActions([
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
            'index' => ManageAiResponseRules::route('/'),
        ];
    }
}
