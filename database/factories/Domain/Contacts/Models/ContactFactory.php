<?php

namespace Database\Factories\Domain\Contacts\Models;

use App\Domain\Contacts\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected $model = Contact::class;

    public function definition(): array
    {
        return [
            'tenant_id' => 1,
            'name' => $this->faker->name(),
            'primary_phone' => $this->faker->phoneNumber(),
            'primary_email' => $this->faker->safeEmail(),
            'attributes' => [],
            'tags' => [],
        ];
    }
}
