<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\SkuMasterService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class SkuMasterFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return SkuMasterService::class;
    }
}
