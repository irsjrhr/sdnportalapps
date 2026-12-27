<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\FaceCade;

use App\Services\CardstockServices\BusinessClass\KategoriKegiatanService;
use App\Services\Core\Pattern\InterfaceFaceCade;

class KategoriKegiatanFacade extends InterfaceFaceCade
{
    protected static function getBusinessClass(): string
    {
        return KategoriKegiatanService::class;
    }
}
