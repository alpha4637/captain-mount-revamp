<?php

namespace App\Filament\Admin\Resources\TrekResource\Pages;

use App\Filament\Admin\Resources\TrekResource;
use Filament\Resources\Pages\EditRecord;

use Filament\Actions;

class EditTrek extends EditRecord
{
    protected static string $resource = TrekResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
