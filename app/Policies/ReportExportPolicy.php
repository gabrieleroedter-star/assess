<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ReportExport;
use App\Support\InternalApiPrincipal;

class ReportExportPolicy
{
    public function view(InternalApiPrincipal $principal, ReportExport $reportExport): bool
    {
        return $principal->canRead();
    }
}
