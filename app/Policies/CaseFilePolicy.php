<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\CaseFile;
use App\Support\InternalApiPrincipal;

class CaseFilePolicy
{
    public function viewAny(InternalApiPrincipal $principal): bool
    {
        return $principal->canRead();
    }

    public function view(InternalApiPrincipal $principal, CaseFile $caseFile): bool
    {
        return $principal->canRead();
    }

    public function create(InternalApiPrincipal $principal): bool
    {
        return $principal->canWrite();
    }

    public function update(InternalApiPrincipal $principal, CaseFile $caseFile): bool
    {
        return $principal->canWrite();
    }

    public function generateAssessment(InternalApiPrincipal $principal, CaseFile $caseFile): bool
    {
        return $principal->canWrite();
    }

    public function exportAssessment(InternalApiPrincipal $principal, CaseFile $caseFile): bool
    {
        return $principal->canWrite();
    }

    public function manageResearch(InternalApiPrincipal $principal, CaseFile $caseFile): bool
    {
        return $principal->canWrite();
    }

    public function exportBackgroundCheck(InternalApiPrincipal $principal, CaseFile $caseFile): bool
    {
        return $principal->canWrite();
    }
}
