<?php

declare(strict_types=1);

namespace App\Enums;

enum ReportType: string
{
    case Selection = 'selection';
    case Development = 'development';
    case Teamfit = 'teamfit';
}
