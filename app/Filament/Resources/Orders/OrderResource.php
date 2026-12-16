<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Concerns\UsesDashboardNavigationSettings;
use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Models\Article;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    use UsesDashboardNavigationSettings;

    protected static string $customNavigationKey = 'orders';

    protected static ?string $model = Order::class;

    protected static ?string $navigationLabel = 'Commandes';

    protected static ?string $modelLabel = 'commande';

    protected static ?string $pluralModelLabel = 'commandes';

    protected static string|\UnitEnum|null $navigationGroup = 'Ventes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('message_id'),
                TextInput::make('order_number')
                    ->label('N° de commande')
                    ->placeholder('Généré automatiquement')
                    ->disabled()
                    ->dehydrated(false)
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Select::make('source')
                    ->label('Source')
                    ->options([
                        'whatsapp' => 'WhatsApp',
                        'manuel' => 'Manuelle',
                        'site' => 'Site',
                    ])
                    ->default('manuel')
                    ->disabled()
                    ->dehydrated(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'processing' => 'En préparation',
                        'shipped' => 'Expédiée',
                        'completed' => 'Terminée',
                        'cancelled' => 'Annulée',
                    ])
                    ->default('pending')
                    ->required(),
                TextInput::make('customer_name')
                    ->label('Nom du client')
                    ->required()
                    ->maxLength(255),
                TextInput::make('customer_email')
                    ->label('E-mail')
                    ->email()
                    ->maxLength(255),
                TextInput::make('customer_phone')
                    ->label('Téléphone')
                    ->tel()
                    ->maxLength(50),
                Textarea::make('shipping_address')
                    ->label('Adresse de livraison')
                    ->columnSpanFull(),
                Repeater::make('orderItems')
                    ->label('Articles')
                    ->relationship()
                    ->schema([
                        Select::make('article_id')
                            ->label('Pièce')
                            ->searchable()
                            ->options(fn (): array => Article::query()
                                ->published()
                                ->orderBy('title')
                                ->pluck('title', 'id')
                                ->all())
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set): void {
                                $article = Article::find($state);
                                $set('variant_label', null);
                                $set('variant_sku', null);
                                $set('unit_price', $article?->price ?? 0);
                            })
                            ->required(),
                        Select::make('variant_label')
                            ->label('Variante')
                            ->options(function (Get $get): array {
                                $article = Article::find($get('article_id'));

                                if ($article === null) {
                                    return [];
                                }

                                return collect($article->normalizedVariants())
                                    ->mapWithKeys(fn (array $variant): array => [$variant['label'] => $variant['label']])
                                    ->all();
                            })
                            ->afterStateUpdated(function ($state, Get $get, Set $set): void {
                                $article = Article::find($get('article_id'));
                                $variant = collect($article?->normalizedVariants() ?? [])
                                    ->firstWhere('label', $state);

                                $set('variant_sku', $variant['sku'] ?? null);
                            }),
                        TextInput::make('variant_sku')
                            ->label('Réf.')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('quantity')
                            ->label('Qté')
                            ->integer()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                        TextInput::make('unit_price')
                            ->label('Prix unitaire (FCFA)')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                    ])
                    ->minItems(1)
                    ->required()
                    ->createItemButtonLabel('Ajouter une pièce')
                    ->columnSpanFull(),
                TextInput::make('total_amount')
                    ->label('Montant total (FCFA)')
                    ->numeric()
                    ->disabled()
                    ->dehydrated()
                    ->default(0),
                Textarea::make('notes')
                    ->label('Notes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')->label('N°')->searchable()->sortable(),
                TextColumn::make('customer_name')->label('Client')->searchable()->sortable(),
                TextColumn::make('order_items_count')->label('Articles')->counts('orderItems'),
                TextColumn::make('customer_email')->label('E-mail')->searchable(),
                TextColumn::make('total_amount')->label('Total')->numeric(decimalPlaces: 2)->sortable(),
                TextColumn::make('payment_status')
                    ->label('Paiement')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Payée',
                        'failed' => 'Échoué',
                        default => 'Non payée',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'failed' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('payment_method')
                    ->label('Moyen')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'mtn' => 'MTN MoMo',
                        'moov' => 'Moov Money',
                        'celtiis' => 'Celtiis Cash',
                        'card' => 'Carte',
                        default => '—',
                    }),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed', 'shipped' => 'success',
                        'cancelled' => 'danger',
                        'processing' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->label('Créée le')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Statut de paiement')
                    ->options([
                        'unpaid' => 'Non payée',
                        'paid' => 'Payée',
                        'failed' => 'Échoué',
                    ]),
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'processing' => 'En préparation',
                        'shipped' => 'Expédiée',
                        'completed' => 'Terminée',
                        'cancelled' => 'Annulée',
                    ]),
            ])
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
            'index' => ManageOrders::route('/'),
            'create' => CreateOrder::route('/create'),
        ];
    }
}
