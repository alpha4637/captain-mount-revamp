<?php

namespace App\Filament\Admin\Resources\TrekResource\Pages;

use App\Filament\Admin\Resources\TrekResource;
use Filament\Resources\Pages\ListRecords;

use Filament\Actions;

class ListTreks extends ListRecords
{
    protected static string $resource = TrekResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
