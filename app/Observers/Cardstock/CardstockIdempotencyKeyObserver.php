<?php

declare(strict_types=1);

namespace App\Observers\Cardstock;

use App\Observers\BaseAuditObserver;

class CardstockIdempotencyKeyObserver extends BaseAuditObserver
{
    // Cleanup key kadaluarsa diperbolehkan sesuai TTL idempotency.
}
