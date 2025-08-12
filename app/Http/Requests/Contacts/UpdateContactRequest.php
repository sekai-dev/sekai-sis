<?php

namespace App\Http\Requests\Contacts;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'primary_phone' => ['sometimes', 'nullable', 'string', 'max:255'],
            'primary_email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'attributes' => ['sometimes', 'array'],
            'tags' => ['sometimes', 'array'],
            'last_seen_at' => ['sometimes', 'date'],
        ];
    }
}
