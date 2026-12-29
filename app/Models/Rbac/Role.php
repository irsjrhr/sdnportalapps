<?php

namespace App\Models\Rbac;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $connection = 'db_core';
    protected $table = 'roles';
}
