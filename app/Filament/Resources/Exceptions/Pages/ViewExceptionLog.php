<?php

namespace App\Filament\Resources\Exceptions\Pages;

use App\Filament\Resources\Exceptions\ExceptionLogResource;
use Filament\Resources\Pages\ViewRecord;

class ViewExceptionLog extends ViewRecord
{
    protected static string $resource = ExceptionLogResource::class;
}
