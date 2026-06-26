<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\V1;

use App\Rules\PublicResearchUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResearchSourceRequest extends FormRequest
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
            'url' => ['nullable', 'url', 'max:2048', new PublicResearchUrl],
            'title' => ['required', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:160'],
            'published_at' => ['nullable', 'date'],
            'source_category' => ['nullable', 'string', Rule::in([
                'company',
                'register',
                'news',
                'interview',
                'social',
                'publication',
                'legal',
                'manual',
                'other',
            ])],
            'credibility' => ['nullable', 'string', Rule::in(['high', 'medium', 'low'])],
            'excerpt' => ['nullable', 'string', 'max:5000'],
            'findings' => ['nullable', 'array', 'max:25'],
            'findings.*.finding_type' => ['nullable', 'string', Rule::in(['fact', 'opinion', 'inconsistency', 'gap', 'red_flag', 'positive_signal'])],
            'findings.*.statement' => ['required_with:findings', 'string', 'max:2000'],
            'findings.*.fact_or_opinion' => ['nullable', 'string', Rule::in(['fact', 'opinion', 'inference'])],
            'findings.*.credibility' => ['nullable', 'string', Rule::in(['high', 'medium', 'low'])],
            'findings.*.confidence' => ['nullable', 'string', Rule::in(['high', 'medium', 'low'])],
            'findings.*.risk_level' => ['nullable', 'string', Rule::in(['high', 'medium', 'low'])],
            'findings.*.requires_clarification' => ['nullable', 'boolean'],
            'findings.*.metadata' => ['nullable', 'array'],
            'metadata' => ['nullable', 'array'],
        ];
    }
}
