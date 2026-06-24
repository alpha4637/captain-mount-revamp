<?php

namespace App\Filament\Admin\Resources\WhatsAppConfigResource\Pages;

use App\Filament\Admin\Resources\WhatsAppConfigResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWhatsAppConfigs extends ListRecords
{
    protected static string $resource = WhatsAppConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
