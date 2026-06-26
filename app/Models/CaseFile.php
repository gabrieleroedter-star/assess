<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReportType;
use Database\Factories\CaseFileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'title',
    'subject_key',
    'role',
    'organization',
    'branding',
    'report_type',
    'status',
])]
class CaseFile extends Model
{
    /** @use HasFactory<CaseFileFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'report_type' => ReportType::class,
        ];
    }

    public function assessmentInputs(): HasMany
    {
        return $this->hasMany(AssessmentInput::class);
    }

    public function anonymizationKeyEntries(): HasMany
    {
        return $this->hasMany(AnonymizationKeyEntry::class);
    }

    public function assessmentProfiles(): HasMany
    {
        return $this->hasMany(AssessmentProfile::class);
    }

    public function reportDraft(): HasOne
    {
        return $this->hasOne(ReportDraft::class)->latestOfMany();
    }

    public function reportExports(): HasMany
    {
        return $this->hasMany(ReportExport::class);
    }

    public function backgroundCheckExports(): HasMany
    {
        return $this->hasMany(BackgroundCheckExport::class);
    }

    public function researchSubject(): HasOne
    {
        return $this->hasOne(ResearchSubject::class);
    }

    public function researchSources(): HasMany
    {
        return $this->hasMany(ResearchSource::class);
    }

    public function researchFindings(): HasMany
    {
        return $this->hasMany(ResearchFinding::class);
    }
}
