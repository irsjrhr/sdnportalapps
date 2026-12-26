<?php

namespace App\Models\Master;

use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';
    protected $table = 'roles';
}
