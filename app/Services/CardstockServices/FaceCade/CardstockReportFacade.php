<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\CardstockReportService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class CardstockReportFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return CardstockReportService::class;
    }
}
