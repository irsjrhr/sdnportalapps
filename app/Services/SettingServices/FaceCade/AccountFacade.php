<?php

declare(strict_types=1);

namespace App\Services\SettingServices\FaceCade;

use App\Services\Core\Pattern\InterfaceFaceCade;
use App\Services\SettingServices\BusinessClass\AccountService;

class AccountFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return AccountService::class;
    }
}
