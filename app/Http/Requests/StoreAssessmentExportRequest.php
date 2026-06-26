<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssessmentExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'final_approved' => ['accepted'],
            'reviewed_by' => ['required', 'string', 'max:120'],
            'review_note' => ['required', 'string', 'max:1200'],
            'anonymized_confirmed' => ['accepted'],
            'interpretation_reviewed' => ['accepted'],
            'format' => ['sometimes', 'string', Rule::in(['html', 'pdf', 'docx'])],
        ];
    }
}
