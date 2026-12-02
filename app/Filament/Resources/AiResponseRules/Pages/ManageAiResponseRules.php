<?php

namespace App\Filament\Resources\AiResponseRules\Pages;

use App\Filament\Resources\AiResponseRules\AiResponseRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAiResponseRules extends ManageRecords
{
    protected static string $resource = AiResponseRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
