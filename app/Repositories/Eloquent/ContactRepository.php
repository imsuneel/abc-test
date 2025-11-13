<?php

namespace App\Repositories\Eloquent;
use App\Models\Contact;
use App\Repositories\Interfaces\ContactRepositoryInterface;


class ContactRepository implements ContactRepositoryInterface
{
    public function create(array $data)
    {
        return Contact::create($data);
    }
}