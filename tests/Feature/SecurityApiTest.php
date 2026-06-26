<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_remains_available_locally_when_internal_key_is_not_configured(): void
    {
        config(['services.internal_api.key' => null]);

        $this->getJson('/api/v1/cases')
            ->assertOk()
            ->assertHeader('x-content-type-options', 'nosniff')
            ->assertHeader('x-frame-options', 'DENY')
            ->assertHeader('content-security-policy', "default-src 'self'; frame-ancestors 'none'; base-uri 'self'");
    }

    public function test_api_blocks_requests_without_internal_key_when_configured(): void
    {
        config(['services.internal_api.key' => 'phase-d-secret']);

        $this->getJson('/api/v1/cases')
            ->assertForbidden();
    }

    public function test_api_accepts_valid_internal_key_when_configured(): void
    {
        config(['services.internal_api.key' => 'phase-d-secret']);

        $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->getJson('/api/v1/cases')
            ->assertOk();
    }

    public function test_viewer_role_can_read_but_not_write(): void
    {
        config([
            'services.internal_api.key' => 'phase-d-secret',
            'services.internal_api.role' => 'viewer',
        ]);

        $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->getJson('/api/v1/cases')
            ->assertOk();

        $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->postJson('/api/v1/cases', [
                'title' => 'Readonly Case',
                'subject_key' => 'P-READ',
                'role' => 'CEO',
                'organization' => 'ORG-READ',
            ])
            ->assertForbidden();
    }

    public function test_viewer_role_cannot_generate_or_export_case_outputs(): void
    {
        config([
            'services.internal_api.key' => 'phase-d-secret',
            'services.internal_api.role' => 'operator',
        ]);

        $caseId = $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->postJson('/api/v1/cases', [
                'title' => 'Policy Case',
                'subject_key' => 'P-POL',
                'role' => 'CEO',
                'organization' => 'ORG-POL',
            ])
            ->json('data.id');

        config(['services.internal_api.role' => 'viewer']);

        $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->postJson("/api/v1/cases/{$caseId}/assessment/generate")
            ->assertForbidden();

        $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->postJson("/api/v1/cases/{$caseId}/background-check/generate")
            ->assertForbidden();
    }

    public function test_operator_role_can_write(): void
    {
        config([
            'services.internal_api.key' => 'phase-d-secret',
            'services.internal_api.role' => 'operator',
        ]);

        $this->withHeader('X-Internal-Api-Key', 'phase-d-secret')
            ->postJson('/api/v1/cases', [
                'title' => 'Operator Case',
                'subject_key' => 'P-OP',
                'role' => 'CEO',
                'organization' => 'ORG-OP',
            ])
            ->assertCreated();
    }
}
