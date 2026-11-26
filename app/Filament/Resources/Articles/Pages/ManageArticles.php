<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageArticles extends ManageRecords
{
    protected static string $resource = ArticleResource::class;

    // Page
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Créer un article'),
        ];
    }
}
