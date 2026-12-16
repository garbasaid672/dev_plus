<?php

namespace App\Filament\Resources\Articles;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Filament\Resources\Articles\Pages\ManageArticles;
use App\Models\Article;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'articles';

    protected static ?string $model = Article::class;

    protected static ?string $navigationLabel = 'Articles';

    protected static ?string $modelLabel = 'article';

    protected static ?string $pluralModelLabel = 'articles';

    protected static string|\UnitEnum|null $navigationGroup = 'Catalogue';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Catégorie')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                FileUpload::make('photo')
                    ->label('Photo principale')
                    ->image()
                    ->disk('public')
                    ->directory('articles')
                    ->visibility('public'),
                FileUpload::make('gallery')
                    ->label('Galerie photos')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('public')
                    ->directory('articles/gallery')
                    ->visibility('public')
                    ->columnSpanFull(),
                TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('price')
                    ->label('Prix de base')
                    ->numeric()
                    ->minValue(0)
                    ->suffix(config('shop.currency', 'FCFA')),
                Toggle::make('is_featured')
                    ->label('Pièce phare (Accueil)')
                    ->default(false),
                Textarea::make('excerpt')
                    ->label('Résumé éditorial')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('variants')
                    ->label('Variantes (Tailles, Longueurs, Contenances)')
                    ->schema([
                        TextInput::make('group')
                            ->label('Attribut (ex. Taille, Contenance)')
                            ->maxLength(80),
                        TextInput::make('label')
                            ->label('Option (ex. 54, 50 ml, Noir)')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('price')
                            ->label('Tarif spécifique')
                            ->numeric()
                            ->minValue(0)
                            ->suffix(config('shop.currency', 'FCFA')),
                        TextInput::make('sku')
                            ->label('Référence')
                            ->maxLength(80),
                        Toggle::make('in_stock')
                            ->label('Disponible')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->defaultItems(0)
                    ->addActionLabel('Ajouter une variante')
                    ->collapsible()
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('Contenu')
                    ->required()
                    ->rows(12)
                    ->columnSpanFull(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'draft' => 'Brouillon',
                        'published' => 'Publié',
                    ])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')
                    ->label('Date de publication'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $homepageIds = Article::homepageArticleIds();

        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Photo')
                    ->disk('public')
                    ->visibility('public')
                    ->square(),
                TextColumn::make('title')->label('Titre')->searchable()->sortable(),
                TextColumn::make('category.name')->label('Catégorie')->sortable(),
                TextColumn::make('price')
                    ->label('Prix')
                    ->numeric(decimalPlaces: 0)
                    ->suffix(' '.config('shop.currency', 'FCFA'))
                    ->sortable(),
                IconColumn::make('is_featured')->label('Phare')->boolean(),
                TextColumn::make('on_homepage')
                    ->label('Page d’accueil')
                    ->badge()
                    ->getStateUsing(fn (Article $record): string => (
                        $record->status === 'published'
                        && ($homepageIds !== []
                            ? in_array($record->getKey(), $homepageIds, true)
                            : $record->is_featured)
                    ) ? 'Oui' : 'Non')
                    ->color(fn (string $state): string => $state === 'Oui' ? 'primary' : 'gray'),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray'),
                TextColumn::make('published_at')->label('Publication')->dateTime()->sortable(),
                TextColumn::make('created_at')->label('Créé le')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'draft' => 'Brouillon',
                        'published' => 'Publié',
                    ]),
                TernaryFilter::make('on_homepage')
                    ->label('Sur la page d’accueil')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->onHomepage(),
                        false: fn (Builder $query): Builder => $query->where(function (Builder $query) use ($homepageIds): void {
                            $query->where('status', '!=', 'published');

                            if ($homepageIds !== []) {
                                $query->orWhereNotIn('id', $homepageIds);
                            } else {
                                $query->orWhere('is_featured', false);
                            }
                        }),
                    ),
            ])
            ->emptyStateHeading('Aucun article pour le moment')
            ->emptyStateDescription('Créez d’abord une catégorie dans Catalogue → Catégories, puis créez un article avec le statut « Publié » : il apparaîtra ici, sur la page d’accueil et dans le tableau de bord.')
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
            'index' => ManageArticles::route('/'),
        ];
    }
}
