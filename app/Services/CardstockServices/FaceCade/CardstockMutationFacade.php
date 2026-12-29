<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\CardstockMutationService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class CardstockMutationFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return CardstockMutationService::class;
    }
}
