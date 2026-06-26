<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCaseFileRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:160'],
            'subject_key' => ['required', 'string', 'max:80'],
            'role' => ['required', 'string', 'max:160'],
            'organization' => ['required', 'string', 'max:160'],
            'branding' => ['nullable', 'string', Rule::in(['slup', 'roedter', 'chefaerzte', 'ypc'])],
            'report_type' => ['nullable', 'string', Rule::in(['selection', 'development', 'teamfit'])],
        ];
    }
}
