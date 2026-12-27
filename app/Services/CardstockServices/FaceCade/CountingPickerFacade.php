<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\CountingPickerService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class CountingPickerFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return CountingPickerService::class;
    }
}
