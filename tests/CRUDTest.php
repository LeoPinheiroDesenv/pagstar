<?php

namespace Tests;

use App\Models\User;
use Laravel\Passport\Passport;

trait CRUDTest
{
    public function test_create_resource(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());

        $resourceCount = $mock['resource']::count();
        $response = $this->post($mock['endpoint'], $mock['body']);

        $resourceCountAfterCreate = $mock['resource']::count();
        $response->assertSuccessful();
        $this->assertEquals($resourceCount + 1, $resourceCountAfterCreate, 'The count of records in the database doesn\'t corresponde to the expected value.');
    }

    public function test_cant_create_resource_without_body(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());
        $response = $this->post($mock['endpoint']);
        $response->assertUnprocessable();
        $this->assertIsArray($response->json(), 'Given value is not a array');
    }

    public function test_cant_create_resource_with_partial_body(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());
        $response = $this->post($mock['endpoint'], $this->generatePartialBody($mock['body'], true));
        $response->assertUnprocessable();
        $this->assertIsArray($response->json(), 'Given value is not a array');

    }

    public function test_cant_update_resource_with_invalid_id(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());
        $response = $this->put($mock['endpoint'] . '/10000000000', $mock['body']);
        $response->assertStatus(404);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertArrayHasKey('message', $response->json(), 'Array does not contains key: message');
        $this->assertEquals(["message" => "Not Found"], $response->json(), "Given value does not match with the expected");
    }

    public function test_if_total_of_resources_in_database_is_equal_to_returned_by_api(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());

        $resourceCount = $mock['resource']::all()->count();
        $response = $this->get($mock['endpoint']);

        $response->assertStatus(200);
        $response->assertJsonCount($resourceCount);
        $this->assertIsArray($response->json(), 'Given value is not a ARRAY');
    }

    public function test_api_return_resource_by_id(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());
        $resource = $mock['resource']::all()->first();
        $response = $this->get($mock['endpoint'] . "/$resource->id");
        $response->assertStatus(200);
        $this->assertIsArray($response->json(), 'Given value is not a array');
        $this->assertEmpty(array_diff_key($resource->toArray(), $response->json()));
    }

    public function test_api_not_return_resource_with_invalid_id(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());

        $response = $this->get($mock['endpoint'] . "/10000000000");

        $response->assertStatus(404);
        $this->assertIsArray($response->json(), 'Given value is not a ARRAY');
        $this->assertArrayHasKey('message', $response->json());
        $this->assertEquals('Not Found', $response->json()['message']);
    }

    public function test_delete_resource_by_id(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());
        $resourceCount = $mock['resource']::all(['id'])->count();
        $newResource = $mock['resource']::factory(1)->create()->first();
        $response = $this->delete($mock['endpoint'] . "/$newResource->id");
        $resourceCountAfterDelete = $mock['resource']::all(['id'])->count();
        $response->assertNoContent();
        $this->assertEmpty($mock['resource']::find($newResource->id), "The record with the id: $newResource->id, still exists in the database.");
        $this->assertEquals($resourceCount, $resourceCountAfterDelete);
    }

    /**
     * Test if API has error on delete resource with invalid id
     */
    public function test_cant_delete_resource_with_invalid_id(): void
    {
        $mock = $this->defineCRUDDependencies();
        Passport::actingAs(User::factory()->make());

        $response = $this->delete($mock['endpoint'] . "/10000000000");

        $response->assertNotFound();
        $this->assertIsArray($response->json(), 'Given value is not a ARRAY');
        $this->assertArrayHasKey('message', $response->json());
        $this->assertEquals('Not Found', $response->json()['message']);
    }

    private function generatePartialBody(array $body, bool $canReturnEmpty = false): array
    {
        $total = count($body);
        if ($total === 1 && $canReturnEmpty) {
            return [];
        }
        $length = ($total <= 2) ? 1 : rand(1, ($total - 2));
        return array_slice($body, 0, $length, true);
    }
}
