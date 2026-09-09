<?php

namespace App\Filament\Warga\Resources\TagihanResource\Pages;

use App\Filament\Warga\Resources\TagihanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTagihans extends ListRecords
{
    protected static string $resource = TagihanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
