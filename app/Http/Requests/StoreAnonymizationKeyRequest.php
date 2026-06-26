<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnonymizationKeyRequest extends FormRequest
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
            'entries' => ['required', 'array', 'min:1', 'max:200'],
            'entries.*.type' => ['required', 'string', Rule::in(['person', 'organization', 'role', 'location', 'date', 'other'])],
            'entries.*.original' => ['required', 'string', 'max:1200'],
            'entries.*.replacement' => ['required', 'string', 'max:120'],
            'entries.*.note' => ['nullable', 'string', 'max:240'],
        ];
    }
}
