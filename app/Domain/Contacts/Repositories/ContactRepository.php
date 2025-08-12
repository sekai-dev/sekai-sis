<?php

namespace App\Domain\Contacts\Repositories;

use App\Domain\Contacts\Models\Contact;

class ContactRepository
{
    public function query()
    {
        return Contact::query();
    }

    public function create(array $data): Contact
    {
        return Contact::create($data);
    }

    public function find(int $id): ?Contact
    {
        return Contact::find($id);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);
        return $contact;
    }
}
