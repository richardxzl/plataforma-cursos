<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiErrorsTest extends TestCase
{
    public function test_api_not_found_responses_are_returned_as_json(): void
    {
        $response = $this->get('/api/endpoint-that-does-not-exist');

        $response
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson([
                'message' => 'The route api/endpoint-that-does-not-exist could not be found.',
            ]);
    }
}
