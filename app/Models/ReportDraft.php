<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ReportDraftFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'case_file_id',
    'status',
    'readiness',
    'detected_instruments',
    'missing_inputs',
    'sections',
    'assumptions',
    'warnings',
])]
class ReportDraft extends Model
{
    /** @use HasFactory<ReportDraftFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'detected_instruments' => 'array',
            'missing_inputs' => 'array',
            'sections' => 'array',
            'assumptions' => 'array',
            'warnings' => 'array',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    public function reportExports(): HasMany
    {
        return $this->hasMany(ReportExport::class);
    }
}
