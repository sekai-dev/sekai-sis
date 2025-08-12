<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Domain\Contacts\Models\Contact */
class ContactResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'name' => $this->name,
            'primary_phone' => $this->primary_phone,
            'primary_email' => $this->primary_email,
            'attributes' => $this->attributes,
            'tags' => $this->tags,
            'last_seen_at' => $this->last_seen_at,
        ];
    }
}
