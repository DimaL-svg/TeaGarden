<?php

namespace App\Filament\Resources\ClubMembers\Pages;

use App\Filament\Resources\ClubMembers\ClubMemberResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewClubMember extends ViewRecord
{
    protected static string $resource = ClubMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
