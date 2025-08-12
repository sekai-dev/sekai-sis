<?php

namespace Tests\Feature;

use App\Domain\Contacts\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_contact(): void
    {
        $response = $this->postJson('/api/v1/contacts', [
            'tenant_id' => 1,
            'name' => 'John Doe',
            'primary_email' => 'john@example.com',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'John Doe');

        $this->assertDatabaseHas('contacts', ['name' => 'John Doe']);
    }

    public function test_lists_contacts(): void
    {
        Contact::factory()->create(['name' => 'Alice']);

        $response = $this->getJson('/api/v1/contacts');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.name', 'Alice');
    }
}
