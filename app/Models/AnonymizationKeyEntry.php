<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'case_file_id',
    'entity_type',
    'original_value',
    'replacement_value',
    'note',
])]
class AnonymizationKeyEntry extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'original_value' => 'encrypted',
        ];
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class);
    }
}
