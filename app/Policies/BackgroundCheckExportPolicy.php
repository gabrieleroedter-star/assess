<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\BackgroundCheckExport;
use App\Support\InternalApiPrincipal;

class BackgroundCheckExportPolicy
{
    public function view(InternalApiPrincipal $principal, BackgroundCheckExport $backgroundCheckExport): bool
    {
        return $principal->canRead();
    }
}
