<?php

namespace App\Filament\Resources\ClubMembers\Pages;

use App\Filament\Resources\ClubMembers\ClubMemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateClubMember extends CreateRecord
{
    protected static string $resource = ClubMemberResource::class;
}
