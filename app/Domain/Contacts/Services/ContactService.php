<?php

namespace App\Domain\Contacts\Services;

use App\Domain\Contacts\Models\Contact;
use App\Domain\Contacts\Repositories\ContactRepository;

class ContactService
{
    public function __construct(private ContactRepository $repository)
    {
    }

    public function list()
    {
        return $this->repository->query()->paginate();
    }

    public function create(array $data): Contact
    {
        return $this->repository->create($data);
    }

    public function find(int $id): ?Contact
    {
        return $this->repository->find($id);
    }

    public function update(Contact $contact, array $data): Contact
    {
        return $this->repository->update($contact, $data);
    }
}
