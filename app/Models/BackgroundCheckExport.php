<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\BackgroundCheckExportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'case_file_id',
    'format',
    'status',
    'file_path',
    'file_name',
    'checksum',
    'metadata',
    'exported_at',
])]
class BackgroundCheckExport extends Model
{
    /** @use HasFactory<BackgroundCheckExportFactory> */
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
}
