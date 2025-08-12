<?php

namespace App\Http\Controllers\Api\V1;

use App\Domain\Contacts\Models\Contact;
use App\Domain\Contacts\Services\ContactService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Contacts\StoreContactRequest;
use App\Http\Requests\Contacts\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use Illuminate\Http\Response;

class ContactController extends Controller
{
    public function __construct(private ContactService $service)
    {
    }

    public function index()
    {
        return ContactResource::collection($this->service->list());
    }

    public function store(StoreContactRequest $request)
    {
        $contact = $this->service->create($request->validated());
        return ContactResource::make($contact);
    }

    public function show(Contact $contact)
    {
        return ContactResource::make($contact);
    }

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $contact = $this->service->update($contact, $request->validated());
        return ContactResource::make($contact);
    }

    public function destroy(Contact $contact): Response
    {
        $contact->delete();
        return response()->noContent();
    }
}
