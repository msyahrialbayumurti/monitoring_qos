<?php

namespace Tests\Feature;

use Tests\TestCase;

class OpsEndpointTest extends TestCase
{
    public function test_ops_endpoint_rejects_invalid_token(): void
    {
        config(['app.ops_token' => 'secret-token']);

        $this->get('/api/ops/wrong-token')->assertNotFound();
    }

    public function test_ops_status_reports_application_state(): void
    {
        config(['app.ops_token' => 'secret-token']);

        $this->get('/api/ops/secret-token?action=status')
            ->assertOk()
            ->assertSee('app_key')
            ->assertSee('session_driver');
    }
}
