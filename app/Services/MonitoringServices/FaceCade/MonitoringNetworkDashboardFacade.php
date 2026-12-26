<?php

declare(strict_types=1);

namespace App\Services\MonitoringServices\FaceCade;

use App\Services\Core\Pattern\InterfaceFaceCade;
use App\Services\MonitoringServices\BusinessClass\MonitoringNetworkDashboardService;

class MonitoringNetworkDashboardFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return MonitoringNetworkDashboardService::class;
    }
}
