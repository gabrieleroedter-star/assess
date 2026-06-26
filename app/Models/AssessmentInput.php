<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AssessmentInputKind;
use Database\Factories\AssessmentInputFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'case_file_id',
    'kind',
    'source_type',
    'original_filename',
    'stored_path',
    'mime_type',
    'size_bytes',
    'text',
    'text_sha256',
    'detected_instruments',
    'metadata',
])]
class AssessmentInput extends Model
{
    /** @use HasFactory<AssessmentInputFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'kind' => AssessmentInputKind::class,
            'detected_instruments' => 'array',
            'metadata' => 'array',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    public function assessmentProfiles(): HasMany
    {
        return $this->hasMany(AssessmentProfile::class);
    }
}
