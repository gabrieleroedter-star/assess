<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAssessmentInputRequest extends FormRequest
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
            'kind' => ['required', 'string', Rule::in(['hogan', 'bip', 'adpersonam', 'role_profile', 'cv', 'certificate', 'other'])],
            'text' => ['required_without:file', 'nullable', 'string', 'max:500000'],
            'file' => [
                'required_without:text',
                'nullable',
                'file',
                'max:20480',
                'mimes:txt,md,csv,pdf,docx',
            ],
        ];
    }
}
