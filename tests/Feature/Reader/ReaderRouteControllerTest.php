<?php

namespace Tests\Feature\Reader;

use Illuminate\Auth\GenericUser;
use Tests\TestCase;

class ReaderRouteControllerTest extends TestCase
{
    private string $apiUrl = '/api/reader/route';

    public function test_unauthenticated_users_cannot_access_reader_route(): void
    {
        $response = $this->getJson($this->apiUrl);

        $response->assertStatus(401);

        $response->assertJson([
            'message' => 'Unauthenticated.',
        ]);
    }


    public function test_authenticated_users_receive_route_not_ready(): void
    {
        $this->actingAs(new GenericUser([
            'id' => 999,
            'name' => 'Test Reader',
            'email' => 'reader@example.test',
        ]));

        $response = $this->getJson($this->apiUrl);

        $response->assertStatus(503);

        $response->assertJson([
            'code' => 'ROUTE_NOT_READY',
            'retryable' => true,
        ]);
    }

  
    public function test_disabled_endpoint_does_not_expose_subscriber_data(): void
    {
        $this->actingAs(new GenericUser([
            'id' => 999,
            'name' => 'Test Reader',
            'email' => 'reader@example.test',
        ]));

        $response = $this->getJson($this->apiUrl);

        $response->assertStatus(503);

        $response->assertJsonMissingPath('subscribers');
        $response->assertJsonMissingPath('route');
        $response->assertJsonMissingPath('period');
    }
}