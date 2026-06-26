<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AssessmentProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'case_file_id',
    'assessment_input_id',
    'instrument',
    'normalized_data',
    'confidence',
    'notes',
])]
class AssessmentProfile extends Model
{
    /** @use HasFactory<AssessmentProfileFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'normalized_data' => 'array',
            'confidence' => 'float',
            'notes' => 'array',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }

    public function assessmentInput(): BelongsTo
    {
        return $this->belongsTo(AssessmentInput::class);
    }
}
