<?php

namespace App\Domain\Contacts\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'primary_phone',
        'primary_email',
        'attributes',
        'tags',
        'last_seen_at',
    ];

    protected $casts = [
        'attributes' => 'array',
        'tags' => 'array',
        'last_seen_at' => 'datetime',
    ];
}
