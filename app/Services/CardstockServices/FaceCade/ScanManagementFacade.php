<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\ScanManagementService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class ScanManagementFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return ScanManagementService::class;
    }
}
