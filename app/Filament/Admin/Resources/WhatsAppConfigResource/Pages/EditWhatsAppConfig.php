<?php

namespace App\Filament\Admin\Resources\WhatsAppConfigResource\Pages;

use App\Filament\Admin\Resources\WhatsAppConfigResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWhatsAppConfig extends EditRecord
{
    protected static string $resource = WhatsAppConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
