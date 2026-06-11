<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class Profile extends Page
{
    protected string $view = 'filament.pages.profile';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationLabel = 'Profil';

    protected static string|UnitEnum|null $navigationGroup = 'Account';
}
