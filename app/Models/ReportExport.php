<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ReportExportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'case_file_id',
    'report_draft_id',
    'format',
    'status',
    'branding',
    'report_type',
    'file_path',
    'file_name',
    'checksum',
    'metadata',
    'exported_at',
])]
class ReportExport extends Model
{
    /** @use HasFactory<ReportExportFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'exported_at' => 'datetime',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    public function reportDraft(): BelongsTo
    {
        return $this->belongsTo(ReportDraft::class);
    }
}
