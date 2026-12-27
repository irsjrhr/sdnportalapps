<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\OpeningBalanceService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class OpeningBalanceFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return OpeningBalanceService::class;
    }
}
