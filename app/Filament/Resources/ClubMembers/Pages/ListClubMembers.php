<?php

namespace App\Filament\Resources\ClubMembers\Pages;

use App\Filament\Resources\ClubMembers\ClubMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClubMembers extends ListRecords
{
    protected static string $resource = ClubMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
