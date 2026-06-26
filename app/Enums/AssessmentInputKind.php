<?php

declare(strict_types=1);

namespace App\Enums;

enum AssessmentInputKind: string
{
    case Hogan = 'hogan';
    case Bip = 'bip';
    case AdPersonam = 'adpersonam';
    case RoleProfile = 'role_profile';
    case Cv = 'cv';
    case Certificate = 'certificate';
    case Other = 'other';
}
